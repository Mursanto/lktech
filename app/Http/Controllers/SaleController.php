<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Exports\SalesExport;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Excel;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'saleDetails.product']);

        $query->when($request->search, function ($q) use ($request) {
            $search = trim($request->search);
            $idSearch = $search;
            
            // Bersihkan format invoice seperti #INV-000019 atau #000019 menjadi 19
            if (preg_match('/^#?INV-0*(\d+)$/i', $search, $matches)) {
                $idSearch = $matches[1];
            } elseif (preg_match('/^#?0*(\d+)$/i', $search, $matches)) {
                $idSearch = $matches[1];
            }

            $q->where(function($q) use ($search, $idSearch) {
                $q->where('id', 'LIKE', "%{$idSearch}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        });

        $query->when($request->payment_method, function ($q) use ($request) {
            $q->where('payment_method', $request->payment_method);
        });

        $sales = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());
            
        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create()
    {
        $customers = \App\Models\Customer::all();

        // Ambil produk dengan status available, dikelompokkan berdasarkan kategori
        $groupedProducts = \App\Models\Product::with('category')
            ->where('status', 'available')
            ->get()
            ->groupBy(function($data) {
                return $data->category->name ?? 'Lainnya';
            });

        // Flat list untuk JS PRODUCTS constant (hindari query kompleks di dalam @json Blade)
        $productsJson = \App\Models\Product::with('category')
            ->where('status', 'available')
            ->get()
            ->map(fn($p) => [
                'id'       => $p->id,
                'text'     => ($p->brand ?? '') . ' ' . ($p->model_series ?? '') . ' — ' . ($p->serial_number ?? 'N/A') . ' (Stok: ' . $p->stock . ')',
                'price'    => (float)($p->selling_price ?? 0),
                'stock'    => (int)$p->stock,
                'category' => $p->category->name ?? 'Lainnya',
                'type_category' => $p->category->type_category ?? 'hardware',
                'sn'       => $p->serial_number ?? '',
            ])->values()->toArray();

        return view('sales.create', compact('customers', 'groupedProducts', 'productsJson'));
    }


    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            $sale = \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
                // 1. Tentukan ID Pelanggan
                $customerId = null;
                if ($request->is_new_customer == '1') {
                    // Cari berdasarkan NOMOR HP (kunci utama identifikasi pelanggan).
                    // Jika nomor sudah ada → UPDATE nama, email, alamat dengan data terbaru.
                    // Jika nomor belum ada → buat pelanggan baru.
                    $customer = \App\Models\Customer::updateOrCreate(
                        [
                            'phone' => $request->new_customer_phone,
                        ],
                        [
                            'name'    => $request->new_customer_name,
                            'email'   => $request->new_customer_email,
                            'address' => $request->new_customer_address ?? '',
                        ]
                    );
                    $customerId = $customer->id;
                } elseif ($request->filled('customer_id')) {
                    $customerId = $request->customer_id;
                }

                // 2. Buat "Faktur Induk" (Tabel Sales) DULU dengan nilai 0
                // Ingat: Tabel sales TIDAK punya kolom quantity dan product_id
                // Gunakan tanggal dari form (support backdate), fallback ke sekarang
                $transactionDate = $request->filled('transaction_date')
                    ? \Carbon\Carbon::parse($request->transaction_date)
                    : now();

                $discount = $request->input('discount', 0);
                
                $sale = \App\Models\Sale::create([
                    'customer_id' => $customerId,
                    'subtotal' => 0,
                    'discount' => $discount,
                    'total_amount' => 0,
                    'profit_amount' => 0,
                    'user_id' => auth()->id() ?? 1,
                    'transaction_date' => $transactionDate,
                    'payment_method' => $request->input('payment_method', 'cash'),
                    'notes' => $request->input('notes')
                ]);

                $subtotal = 0;
                $totalPurchasePrice = 0;
                $totalProfit = 0;

                // Hitung total subtotal dulu untuk proporsi diskon
                foreach ($request->items as $item) {
                    $product = \App\Models\Product::lockForUpdate()->findOrFail($item['product_id']);
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->brand} tidak mencukupi! Sisa: {$product->stock}");
                    }
                    $subtotal += ($product->selling_price * $item['quantity']);
                    $totalPurchasePrice += ($product->purchase_price * $item['quantity']);
                }

                $grandTotal = $subtotal - $discount;

                // Validasi Margin: Grand Total tidak boleh lebih kecil dari Harga Modal
                if ($grandTotal < $totalPurchasePrice) {
                    throw new \Exception("Diskon terlalu besar! Total Akhir (Rp " . number_format($grandTotal, 0, ',', '.') . ") lebih rendah dari Total Modal (Rp " . number_format($totalPurchasePrice, 0, ',', '.') . ").");
                }

                $discountRemaining = $discount;
                $itemsCount = count($request->items);
                $loopIndex = 0;

                // 3. Loop Item: Potong Stok & Simpan ke Tabel Anak (SaleDetail)
                foreach ($request->items as $item) {
                    $loopIndex++;
                    $product = \App\Models\Product::findOrFail($item['product_id']);
                    
                    $itemSubtotal = $product->selling_price * $item['quantity'];
                    
                    // Proporsi diskon untuk item ini
                    if ($loopIndex === $itemsCount) {
                        $itemDiscount = $discountRemaining; // Sisa diskon untuk item terakhir (menghindari selisih pembulatan)
                    } else {
                        $itemDiscount = $subtotal > 0 ? (int) round(($itemSubtotal / $subtotal) * $discount) : 0;
                        $discountRemaining -= $itemDiscount;
                    }

                    // Profit = (Harga Jual - Harga Beli) * Qty - Diskon Item
                    $profit = (($product->selling_price - $product->purchase_price) * $item['quantity']) - $itemDiscount; 
                    $totalProfit += $profit;

                    // Simpan Rincian ke SaleDetail
                    \App\Models\SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price_at_transaction' => $product->selling_price,
                        'purchase_price' => $product->purchase_price ?? 0,
                        'profit' => $profit,
                        'manual_sn' => $item['manual_sn'] ?? null
                    ]);

                    // Potong stok gudang
                    $product->stock -= $item['quantity'];
                    if ($product->stock <= 0) {
                        $product->stock = 0;
                        $product->status = 'sold';
                    }
                    $product->save();
                }

                // 4. Update Faktur Induk dengan Total Harga & Laba yang sebenarnya
                $sale->update([
                    'subtotal' => $subtotal,
                    'total_amount' => $grandTotal,
                    'profit_amount' => $totalProfit
                ]);

                return $sale; // <--- WAJIB TAMBAHKAN INI DI AKHIR TRANSAKSI
            });

            return redirect()->route('sales.show', $sale->id)->with('success', 'Penjualan sukses disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified sale.
     */
    public function show(Sale $sale)
    {
        $sale->load(['user', 'saleDetails.product.category']);
        
        return view('sales.show', compact('sale'));
    }

    /**
     * Generate PDF invoice for the sale.
     */
    public function generateInvoice(Sale $sale)
    {
        $sale->load(['user', 'saleDetails.product.category']);
        
        $data = [
            'sale' => $sale,
            'company' => [
                'name' => 'LKTECH',
                'address' => 'Jl. Teknologi No. 123, Jakarta, Indonesia',
                'phone' => '+62 21 1234 5678',
                'email' => 'info@lktech.com',
            ],
            'warranty_terms' => [
                'Garansi 1 tahun untuk kerusakan hardware (bukan karena human error)',
                'Garansi tidak berlaku untuk kerusakan akibat jatuh, air, atau modifikasi',
                'Service garansi hanya berlaku di service center resmi LKTECH',
                'Baterai dan charger garansi 6 bulan',
                'Software dan driver tidak termasuk dalam garansi',
            ],
        ];

        $pdf = Pdf::loadView('sales.invoice', $data);
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Download the PDF with a formatted filename
        $filename = 'Invoice-LKTECH-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT) . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit(Sale $sale)
    {
        $sale->load(['customer', 'saleDetails.product']);
        $customers = \App\Models\Customer::orderBy('name')->get();
        
        // Ambil produk (termasuk yang sudah habis tapi ada di transaksi ini)
        $products = \App\Models\Product::with('category')
            ->where('status', 'available')
            ->orWhereIn('id', $sale->saleDetails->pluck('product_id'))
            ->get();
        
        $groupedProducts = $products->groupBy(function($data) {
            return $data->category->name ?? 'Lainnya';
        });


        $productsJson = $products->map(fn($p) => [
            'id'       => $p->id,
            'text'     => ($p->brand ?? '') . ' ' . ($p->model_series ?? '') . ' — ' . ($p->serial_number ?? 'N/A') . ' (Stok: ' . $p->stock . ')',
            'price'    => (float)($p->selling_price ?? 0),
            'stock'    => (int)$p->stock,
            'category' => $p->category->name ?? 'Lainnya',
            'type_category' => $p->category->type_category ?? 'hardware',
            'sn'       => $p->serial_number ?? '',
        ])->values()->toArray();

        return view('sales.edit', compact('sale', 'customers', 'groupedProducts', 'productsJson'));
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required',
            'payment_status' => 'nullable|in:pending,success,failed,cancelled',
        ]);

        try {
            $shouldSendPaidEmail = false;

            DB::transaction(function () use ($request, $sale, &$shouldSendPaidEmail) {
                // 1. Kembalikan stok item lama
                foreach ($sale->saleDetails as $oldDetail) {
                    $product = Product::find($oldDetail->product_id);
                    if ($product) {
                        $product->increment('stock', $oldDetail->quantity);
                        if ($product->stock > 0) {
                            $product->status = 'available';
                        }
                        $product->save();
                    }
                }

                // 2. Hapus detail lama
                $sale->saleDetails()->delete();

                // 3. Update Identitas Pelanggan (jika ada)
                $customerId = $sale->customer_id;
                if ($request->is_new_customer == '1') {
                    // updateOrCreate by phone: update data jika nomor sudah ada, buat baru jika belum
                    $customer = Customer::updateOrCreate(
                        ['phone' => $request->new_customer_phone],
                        [
                            'name'    => $request->new_customer_name,
                            'email'   => $request->new_customer_email,
                            'address' => $request->new_customer_address ?? '',
                        ]
                    );
                    $customerId = $customer->id;
                } elseif ($request->filled('customer_id')) {
                    $customerId = $request->customer_id;
                }

                $discount = $request->input('discount', 0);
                
                $subtotal = 0;
                $totalPurchasePrice = 0;
                $totalProfit = 0;

                // Hitung total subtotal dulu untuk proporsi diskon
                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->brand} tidak mencukupi! Sisa: {$product->stock}");
                    }
                    
                    $subtotal += ($product->selling_price * $item['quantity']);
                    $totalPurchasePrice += (($product->purchase_price ?? 0) * $item['quantity']);
                }

                $grandTotal = $subtotal - $discount;

                // Validasi Margin: Grand Total tidak boleh lebih kecil dari Harga Modal
                if ($grandTotal < $totalPurchasePrice) {
                    throw new \Exception("Diskon terlalu besar! Total Akhir (Rp " . number_format($grandTotal, 0, ',', '.') . ") lebih rendah dari Total Modal (Rp " . number_format($totalPurchasePrice, 0, ',', '.') . ").");
                }

                $discountRemaining = $discount;
                $itemsCount = count($request->items);
                $loopIndex = 0;

                // 4. Simpan Item Baru & Potong Stok Baru
                foreach ($request->items as $item) {
                    $loopIndex++;
                    $product = Product::findOrFail($item['product_id']);
                    
                    $itemSubtotal = $product->selling_price * $item['quantity'];
                    
                    // Proporsi diskon untuk item ini
                    if ($loopIndex === $itemsCount) {
                        $itemDiscount = $discountRemaining; // Sisa diskon untuk item terakhir (menghindari selisih pembulatan)
                    } else {
                        $itemDiscount = $subtotal > 0 ? (int) round(($itemSubtotal / $subtotal) * $discount) : 0;
                        $discountRemaining -= $itemDiscount;
                    }

                    // Profit = (Harga Jual - Harga Beli) * Qty - Diskon Item
                    $profit = (($product->selling_price - ($product->purchase_price ?? 0)) * $item['quantity']) - $itemDiscount; 
                    $totalProfit += $profit;

                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price_at_transaction' => $product->selling_price,
                        'purchase_price' => $product->purchase_price ?? 0,
                        'profit' => $profit,
                        'manual_sn' => $item['manual_sn'] ?? null
                    ]);

                    $product->decrement('stock', $item['quantity']);
                    if ($product->stock <= 0) {
                        $product->status = 'sold';
                    }
                    $product->save();
                }

                // 5. Update Faktur Induk
                $saleUpdateData = [
                    'customer_id' => $customerId,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total_amount' => $grandTotal,
                    'profit_amount' => $totalProfit,
                    'payment_method' => $request->payment_method,
                    'notes' => $request->notes,
                ];

                if ($request->has('order_status')) {
                    $saleUpdateData['order_status'] = $request->order_status;
                }

                if ($request->has('payment_status')) {
                    $saleUpdateData['payment_status'] = $request->payment_status;
                }

                $oldPaymentStatus = $sale->payment_status;
                $oldOrderStatus = $sale->order_status;

                $sale->update($saleUpdateData);

                // Tandai untuk kirim email SETELAH transaksi DB commit
                if (
                    isset($saleUpdateData['payment_status']) && $saleUpdateData['payment_status'] === 'success' &&
                    isset($saleUpdateData['order_status']) && $saleUpdateData['order_status'] === 'selesai'
                ) {
                    if ($oldPaymentStatus !== 'success' || $oldOrderStatus !== 'selesai') {
                        $shouldSendPaidEmail = true;
                    }
                }
            });

            if ($shouldSendPaidEmail) {
                $mailError = $this->sendPaidInvoiceEmail($sale, 'edit');
                if ($mailError !== null) {
                    return redirect()->route('sales.index')->with('success', 'Transaksi berhasil diperbarui, namun email invoice gagal dikirim: ' . $mailError);
                }
            }

            return redirect()->route('sales.index')->with('success', 'Transaksi berhasil diperbarui.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal update penjualan #' . $sale->id . ': ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Get sale details to restore product status
            $saleDetails = $sale->saleDetails;
            
            // Restore products to available status
            foreach ($saleDetails as $detail) {
                $detail->product->update(['status' => 'available']);
            }

            // Log the deletion activity
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'sale_deleted',
                'model_type' => Sale::class,
                'model_id' => $sale->id,
                'old_values' => [
                    'customer_name' => $sale->customer_name,
                    'total_amount' => $sale->total_amount,
                    'profit_amount' => $sale->profit_amount,
                ],
                'new_values' => null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Delete sale details first
            $sale->saleDetails()->delete();
            
            // Delete sale
            $sale->delete();

            DB::commit();

            return redirect()
                ->route('sales.index')
                ->with('success', 'Sale deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'An error occurred while deleting the sale: ' . $e->getMessage()]);
        }
    }

    /**
     * Automatically recalculate profit for a sale based on current purchase prices
     */
    public function recalculateProfit(Sale $sale)
    {
        try {
            DB::beginTransaction();
            
            $originalProfit = $sale->profit_amount;
            $newTotalProfit = 0;
            
            foreach ($sale->saleDetails as $detail) {
                $product = $detail->product;
                $sellingPrice = $detail->price_at_transaction;
                $purchasePrice = $product->purchase_price;
                $calculatedProfit = $sellingPrice - $purchasePrice;
                
                // Update sale detail with correct values
                $detail->update([
                    'purchase_price' => $purchasePrice,
                    'profit' => $calculatedProfit,
                ]);
                
                $newTotalProfit += $calculatedProfit;
            }
            
            // Update sale total profit
            $sale->update([
                'profit_amount' => $newTotalProfit,
            ]);
            
            DB::commit();
            
            $profitCorrection = $newTotalProfit - $originalProfit;
            
            return response()->json([
                'success' => true,
                'message' => "Profit recalculated for Sale #{$sale->id}",
                'data' => [
                    'original_profit' => $originalProfit,
                    'new_profit' => $newTotalProfit,
                    'correction' => $profitCorrection,
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error recalculating profit: ' . $e->getMessage()
            ], 500);
        }
    }

    
    
    /**
     * Update tanggal & jam transaksi (untuk koreksi data lama yang jamnya 00:00).
     */
    public function updateDate(Request $request, Sale $sale)
    {
        $request->validate([
            'transaction_date' => 'required|date',
        ]);

        try {
            $newDate = \Carbon\Carbon::parse($request->transaction_date);
            $sale->update(['transaction_date' => $newDate]);

            return redirect()->route('sales.show', $sale->id)
                ->with('success', 'Tanggal transaksi berhasil diperbarui: ' . $newDate->format('d M Y, H:i'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui tanggal: ' . $e->getMessage());
        }
    }

    /**
     * Print the specified sale.
     */
    public function print(Sale $sale)
    {
        // Load sale with relationships
        $sale->load(['saleDetails.product', 'user']);
        
        return view('sales.print', compact('sale'));
    }

    /**
     * Download the specified sale as PDF.
     */
    public function downloadPdf(Sale $sale)
    {
        // Load sale with relationships
        $sale->load(['saleDetails.product', 'user', 'customer']);
        
        // Generate filename based on invoice number
        $filename = 'Invoice-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT) . '.pdf';
        
        // Generate PDF
        $data = [
            'sale' => $sale,
            'company' => [
                'name' => 'LKTECH',
                'address' => 'Jl. Teknologi No. 123, Jakarta, Indonesia',
                'phone' => '+62 21 1234 5678',
                'email' => 'info@lktech.com',
            ],
            'warranty_terms' => [
                'Garansi 1 tahun untuk kerusakan hardware (bukan karena human error)',
                'Garansi tidak berlaku untuk kerusakan akibat jatuh, air, atau modifikasi',
                'Service garansi hanya berlaku di service center resmi LKTECH',
                'Baterai dan charger garansi 6 bulan',
                'Software dan driver tidak termasuk dalam garansi',
            ],
        ];
        $pdf = Pdf::loadView('sales.invoice', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Download the PDF
        return $pdf->download($filename);
    }

    public function export()
    {
        return Excel::download(new SalesExport, 'penjualan.xlsx');
    }

    /**
     * Mark sale as paid (Lunas), deduct stock, and send final invoice.
     */
    public function markAsPaid(Sale $sale)
    {
        if ($sale->payment_status === 'success') {
            return back()->with('error', 'Penjualan ini sudah lunas.');
        }

        try {
            DB::transaction(function () use ($sale) {
                // Sinkronkan profit detail jika ada diskon pada transaksi induk
                if (($sale->discount ?? 0) > 0) {
                    $subtotal = $sale->subtotal > 0 ? $sale->subtotal : $sale->saleDetails->sum(fn($d) => ($d->price_at_transaction ?? 0) * ($d->quantity ?? 1));
                    $discountRemaining = (int) $sale->discount;
                    $itemsCount = $sale->saleDetails->count();
                    $loopIndex = 0;
                    $totalProfit = 0;

                    foreach ($sale->saleDetails as $detail) {
                        $loopIndex++;
                        $itemGross = ($detail->price_at_transaction ?? 0) * ($detail->quantity ?? 1);
                        if ($loopIndex === $itemsCount) {
                            $itemDiscount = $discountRemaining;
                        } else {
                            $itemDiscount = $subtotal > 0 ? (int) round(($itemGross / $subtotal) * $sale->discount) : 0;
                            $discountRemaining -= $itemDiscount;
                        }
                        $modalTotal = ($detail->purchase_price ?? 0) * ($detail->quantity ?? 1);
                        $netProfit = ($itemGross - $itemDiscount) - $modalTotal;
                        $totalProfit += $netProfit;
                        $detail->update(['profit' => $netProfit]);
                    }
                    $sale->update(['profit_amount' => $totalProfit]);
                }

                // Update status
                $sale->update([
                    'payment_status' => 'success',
                    'order_status' => 'diproses'
                ]);
            });

            $mailError = $this->sendPaidInvoiceEmail($sale, 'markAsPaid');
            if ($mailError !== null) {
                return back()->with('success', 'Pembayaran berhasil dikonfirmasi (Lunas), namun gagal mengirim email invoice: ' . $mailError);
            }

            return back()->with('success', 'Pembayaran berhasil dikonfirmasi (Lunas), stok telah dikurangi, dan Invoice telah dikirim ke email pelanggan.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal memproses pembayaran #' . $sale->id . ': ' . $e->getMessage());
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Send invoice email after the database transaction has committed so SMTP/PDF
     * latency cannot hold open or drop the MySQL connection.
     */
    private function sendPaidInvoiceEmail(Sale $sale, string $context): ?string
    {
        $sale->load(['customer', 'saleDetails.product.category']);

        if (!$sale->customer || !$sale->customer->email) {
            return null;
        }

        try {
            \Illuminate\Support\Facades\Mail::to($sale->customer->email)->send(new \App\Mail\OrderInvoiceMail($sale));
            return null;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Gagal mengirim email invoice ({$context}) untuk Sale #{$sale->id}: " . $e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Resend invoice email to customer manually.
     */
    public function resendInvoice(Sale $sale)
    {
        $sale->load(['customer', 'saleDetails.product.category']);

        if (!$sale->customer || !$sale->customer->email) {
            return back()->with('error', 'Pelanggan ini tidak memiliki alamat email yang valid.');
        }

        $mailError = $this->sendPaidInvoiceEmail($sale, 'resend');
        if ($mailError !== null) {
            return back()->with('error', 'Gagal mengirim ulang invoice: ' . $mailError);
        }

        return back()->with('success', 'Invoice berhasil dikirim ulang ke email pelanggan (' . $sale->customer->email . ').');
    }

    /**
     * Cancel a pending sale and restore stock.
     */
    public function cancel(Sale $sale)
    {
        if ($sale->payment_status !== 'pending') {
            return back()->with('error', 'Hanya transaksi dengan status Pending yang dapat dibatalkan.');
        }

        try {
            DB::transaction(function () use ($sale) {
                $sale->update([
                    'payment_status' => 'failed',
                    'order_status' => 'batal'
                ]); // Use 'failed' to denote cancelled in this system

                // Restore stock
                foreach ($sale->saleDetails as $detail) {
                    $product = Product::lockForUpdate()->find($detail->product_id);
                    if ($product) {
                        $product->increment('stock', $detail->quantity);
                        if ($product->stock > 0 && $product->status === 'Sold') {
                            $product->update(['status' => 'available']);
                        }
                    }
                }
            });

            return back()->with('success', 'Transaksi berhasil dibatalkan dan stok produk telah dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Mark sale as completed (Barang sudah disiapkan/dikirim)
     */
    public function completeOrder(Sale $sale)
    {
        if ($sale->order_status !== 'diproses') {
            return back()->with('error', 'Hanya pesanan yang sedang diproses yang dapat diselesaikan.');
        }

        try {
            $sale->update(['order_status' => 'selesai']);
            return back()->with('success', 'Pesanan berhasil diselesaikan. Status pelanggan telah diperbarui menjadi Selesai.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyelesaikan pesanan: ' . $e->getMessage());
        }
    }
}

