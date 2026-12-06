<?php

namespace App\Http\Controllers;

use App\Mail\LkcleanInvoiceMail;
use App\Models\Customer;
use App\Models\LkcleanOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LkcleanOrderController extends Controller
{
    private const PACKAGE_CATALOG = [
        'Easy Clean'    => ['price' => 30000, 'original' => 40000],
        'Basic Clean'   => ['price' => 35000, 'original' => 45000],
        'Deep Clean'    => ['price' => 50000, 'original' => 60000],
        'Premium Clean' => ['price' => 60000, 'original' => 70000],
    ];

    private const ADDON_UNIT_PRICE = 15000;

    /**
     * Store a new LKClean order from the calculator checkout modal.
     */
    public function processCheckout(Request $request)
    {
        // Support both multi-item (`items` array) and single-item payload
        if (!$request->has('items') && $request->filled('package_name')) {
            $request->merge([
                'items' => [[
                    'package_name'  => $request->input('package_name'),
                    'quantity'      => $request->input('quantity', 1),
                    'express_addon' => (bool) $request->input('express_addon', false),
                    'leather_addon' => (bool) $request->input('leather_addon', false),
                ]],
            ]);
        }

        $validated = $request->validate([
            'customer_name'          => 'required|string|max:120',
            'customer_phone'         => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'customer_email'         => 'nullable|email|max:150',
            'customer_address'       => 'nullable|string|max:500',
            'items'                  => 'required|array|min:1|max:20',
            'items.*.package_name'   => 'required|string|in:Easy Clean,Basic Clean,Deep Clean,Premium Clean',
            'items.*.quantity'       => 'required|integer|min:1|max:50',
            'items.*.express_addon'  => 'nullable|boolean',
            'items.*.leather_addon'  => 'nullable|boolean',
            'delivery_option'        => 'required|string|max:120',
            'delivery_distance_km'   => 'nullable|integer|min:0|max:4',
            'notes'                  => 'nullable|string|max:500',
        ], [
            'customer_name.required'  => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_phone.regex'    => 'Format nomor WhatsApp tidak valid.',
            'customer_email.email'    => 'Format email tidak valid.',
            'items.required'          => 'Pilih minimal 1 paket layanan.',
        ]);

        $normalizedItems = [];
        $totalQty = 0;
        $subtotal = 0;
        $discount = 0;
        $totalExpressPrice = 0;
        $totalLeatherPrice = 0;
        $hasExpress = false;
        $hasLeather = false;
        $summaryParts = [];

        foreach ($validated['items'] as $rawItem) {
            $pkg = self::PACKAGE_CATALOG[$rawItem['package_name']];
            $qty = (int) $rawItem['quantity'];
            $expressAddon = (bool) ($rawItem['express_addon'] ?? false);
            $leatherAddon = (bool) ($rawItem['leather_addon'] ?? false);

            $expressPrice = $expressAddon ? self::ADDON_UNIT_PRICE * $qty : 0;
            $leatherPrice = $leatherAddon ? self::ADDON_UNIT_PRICE * $qty : 0;
            $lineTotal = ($pkg['price'] * $qty) + $expressPrice + $leatherPrice;

            $normalizedItems[] = [
                'package_name'        => $rawItem['package_name'],
                'unit_price'          => $pkg['price'],
                'original_unit_price' => $pkg['original'],
                'quantity'            => $qty,
                'express_addon'       => $expressAddon,
                'express_price'       => $expressPrice,
                'leather_addon'       => $leatherAddon,
                'leather_price'       => $leatherPrice,
                'line_total'          => $lineTotal,
            ];

            $totalQty += $qty;
            $subtotal += $lineTotal;
            $discount += ($pkg['original'] - $pkg['price']) * $qty;
            $totalExpressPrice += $expressPrice;
            $totalLeatherPrice += $leatherPrice;
            $hasExpress = $hasExpress || $expressAddon;
            $hasLeather = $hasLeather || $leatherAddon;
            $summaryParts[] = "{$qty}x {$rawItem['package_name']}";
        }

        $firstItem = $normalizedItems[0];
        $packageSummary = count($normalizedItems) > 1
            ? substr(implode(', ', $summaryParts), 0, 100)
            : $firstItem['package_name'];
        $rawDeliveryOption = strip_tags(trim($validated['delivery_option']));
        $isPaidDelivery = str_contains($rawDeliveryOption, '> 2 km');
        $deliveryKm = $isPaidDelivery ? min(4, max(1, (int) ($validated['delivery_distance_km'] ?? 2))) : 0;
        $deliveryFee = $isPaidDelivery ? (max(0, $deliveryKm - 1) * 10000) : 0;
        $recordedDeliveryOption = $isPaidDelivery
            ? "Pickup & Delivery ({$deliveryKm} km)"
            : $rawDeliveryOption;
        $totalAmount = $subtotal + $deliveryFee;

        $name = strip_tags(trim($validated['customer_name']));
        $phone = strip_tags(trim($validated['customer_phone']));
        $email = !empty($validated['customer_email']) ? strtolower(trim($validated['customer_email'])) : null;
        $address = !empty($validated['customer_address']) ? strip_tags(trim($validated['customer_address'])) : null;
        $notes = !empty($validated['notes']) ? strip_tags(trim($validated['notes'])) : null;

        $order = DB::transaction(function () use (
            $name, $phone, $email, $address, $recordedDeliveryOption, $packageSummary, $firstItem,
            $totalQty, $hasExpress, $totalExpressPrice, $hasLeather, $totalLeatherPrice,
            $deliveryFee, $subtotal, $discount, $totalAmount, $notes, $normalizedItems
        ) {
            $customer = null;
            if ($email) {
                $customer = Customer::firstOrCreate(
                    ['email' => $email],
                    ['name' => $name, 'phone' => $phone, 'address' => $address]
                );
            } else {
                $customer = Customer::where('phone', $phone)->first();
            }

            if ($customer) {
                $updateData = ['name' => $name, 'phone' => $phone];
                if ($address) {
                    $updateData['address'] = $address;
                }
                $customer->update($updateData);
            }

            $datePrefix = now()->format('Ymd');
            $todayCount = LkcleanOrder::where('order_code', 'like', "LKC-{$datePrefix}-%")->lockForUpdate()->count() + 1;
            $orderCode = 'LKC-' . $datePrefix . '-' . str_pad((string) $todayCount, 2, '0', STR_PAD_LEFT);

            while (LkcleanOrder::where('order_code', $orderCode)->exists()) {
                $todayCount++;
                $orderCode = 'LKC-' . $datePrefix . '-' . str_pad((string) $todayCount, 2, '0', STR_PAD_LEFT);
            }

            return LkcleanOrder::create([
                'order_code'          => $orderCode,
                'customer_id'         => $customer?->id,
                'customer_name'       => $name,
                'customer_phone'      => $phone,
                'customer_email'      => $email,
                'customer_address'    => $address,
                'package_name'        => $packageSummary,
                'unit_price'          => $firstItem['unit_price'],
                'original_unit_price' => $firstItem['original_unit_price'],
                'quantity'            => $totalQty,
                'express_addon'       => $hasExpress,
                'express_price'       => $totalExpressPrice,
                'leather_addon'       => $hasLeather,
                'leather_price'       => $totalLeatherPrice,
                'delivery_option'     => $recordedDeliveryOption,
                'delivery_fee'        => $deliveryFee,
                'subtotal'            => $subtotal,
                'discount'            => $discount,
                'total_amount'        => $totalAmount,
                'notes'               => $notes,
                'items'               => $normalizedItems,
                'payment_method'      => 'QRIS',
                'payment_status'      => 'pending',
            ]);
        });

        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new LkcleanInvoiceMail($order));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim proforma email LKClean: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success'      => true,
            'order_code'   => $order->order_code,
            'redirect_url' => route('lkclean.payment', $order->order_code),
        ]);
    }

    /**
     * Public payment status page (matching LKTech QRIS checkout/success flow).
     */
    public function showPayment(string $order_code)
    {
        $order = LkcleanOrder::where('order_code', $order_code)->firstOrFail();

        return view('pages.lkclean-payment', compact('order'));
    }

    /**
     * Polling endpoint for "Cek Status" button.
     */
    public function checkStatus(string $order_code)
    {
        $order = LkcleanOrder::where('order_code', $order_code)->firstOrFail();

        return response()->json([
            'payment_status' => $order->payment_status,
            'total_amount'   => $order->total_amount,
        ]);
    }

    /**
     * Allow customer to cancel a pending order.
     */
    public function cancelPayment(string $order_code)
    {
        $order = LkcleanOrder::where('order_code', $order_code)->firstOrFail();

        if ($order->payment_status !== 'pending') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan karena statusnya sudah berubah.');
        }

        $order->update(['payment_status' => 'cancelled']);

        return redirect()->route('lkclean.payment', $order->order_code)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Generate Partner-style LKClean Invoice PDF (download or inline preview).
     */
    public function downloadInvoice(Request $request, string $order_code)
    {
        $order = LkcleanOrder::where('order_code', $order_code)->firstOrFail();

        $pdf = Pdf::loadView('pages.lkclean-invoice', compact('order'));
        $pdf->setPaper('A4', 'portrait');
        $filename = 'Invoice-LKClean-' . $order->order_code . '.pdf';

        if ($request->boolean('preview')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Admin listing page for LKClean orders.
     */
    public function adminIndex(Request $request)
    {
        $query = LkcleanOrder::query()->latest();

        if ($request->filled('status') && in_array($request->status, ['pending', 'success', 'cancelled'], true)) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('order_code', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('customer_phone', 'like', "%{$term}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        $stats = [
            'pending' => LkcleanOrder::where('payment_status', 'pending')->count(),
            'success' => LkcleanOrder::where('payment_status', 'success')->count(),
            'revenue' => LkcleanOrder::where('payment_status', 'success')->sum('total_amount'),
        ];

        return view('lkclean-admin.index', compact('orders', 'stats'));
    }

    /**
     * Mark order as paid (Lunas), optionally updating delivery_fee, and send PDF email.
     */
    public function markPaid(Request $request, LkcleanOrder $order)
    {
        $validated = $request->validate([
            'delivery_fee' => 'nullable|integer|min:0|max:1000000',
        ]);

        if (isset($validated['delivery_fee'])) {
            $order->delivery_fee = (int) $validated['delivery_fee'];
            $order->total_amount = $order->subtotal + $order->delivery_fee;
        }

        $order->payment_status = 'success';
        $order->paid_at = now();
        $order->save();

        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new LkcleanInvoiceMail($order));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email invoice Lunas LKClean: ' . $e->getMessage());
                return back()->with('success', 'Pesanan #' . $order->order_code . ' ditandai LUNAS (email gagal terkirim: ' . $e->getMessage() . ').');
            }
        }

        return back()->with('success', 'Pesanan #' . $order->order_code . ' berhasil ditandai LUNAS.');
    }

    /**
     * Update delivery fee for > 2 km pickup before marking paid.
     */
    public function updateDeliveryFee(Request $request, LkcleanOrder $order)
    {
        $validated = $request->validate([
            'delivery_fee' => 'required|integer|min:0|max:1000000',
        ]);

        $order->delivery_fee = (int) $validated['delivery_fee'];
        $order->total_amount = $order->subtotal + $order->delivery_fee;
        $order->save();

        return back()->with('success', 'Biaya antar-jemput pesanan #' . $order->order_code . ' diperbarui.');
    }

    /**
     * Resend invoice PDF email to customer.
     */
    public function resendInvoice(LkcleanOrder $order)
    {
        if (!$order->customer_email) {
            return back()->with('error', 'Pelanggan tidak mencantumkan alamat email.');
        }

        try {
            Mail::to($order->customer_email)->send(new LkcleanInvoiceMail($order));
            return back()->with('success', 'Invoice PDF berhasil dikirim ke ' . $order->customer_email . '.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /**
     * Cancel order from admin panel.
     */
    public function adminCancel(LkcleanOrder $order)
    {
        if ($order->payment_status === 'success') {
            return back()->with('error', 'Pesanan yang sudah lunas tidak dapat dibatalkan.');
        }

        $order->update(['payment_status' => 'cancelled']);

        return back()->with('success', 'Pesanan #' . $order->order_code . ' dibatalkan.');
    }
}
