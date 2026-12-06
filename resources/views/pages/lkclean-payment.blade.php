<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran LKClean #{{ $order->order_code }} - LKTech</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .qris-modal-overlay {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .qris-modal-content {
            background: #ffffff;
            border-radius: 18px;
            width: 100%;
            max-width: 360px;
            max-height: 92vh;
            overflow-y: auto;
            position: relative;
            padding: 18px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $deadlineTs = $order->created_at->addHours(2)->timestamp;
    $idMonths = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $dl = $order->created_at->addHours(2);
    $deadlineLabel = $dl->day . ' ' . $idMonths[$dl->month] . ' ' . $dl->year . ', ' . $dl->format('H:i') . ' WIB';
    $totalFormatted = 'Rp ' . number_format($order->total_amount, 0, ',', '.');
    $waConfirmMsg = urlencode(
        "Halo Admin LKClean LKTech. Saya ingin konfirmasi pembayaran QRIS untuk pesanan #{$order->order_code} " .
        "({$order->package_name} — Total {$order->quantity} psg) atas nama {$order->customer_name} sejumlah {$totalFormatted}. Berikut bukti transfernya:"
    );
@endphp
<body class="bg-gray-50 text-gray-800 antialiased font-sans min-h-screen flex flex-col">

    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm flex items-center justify-between px-4 h-14 lg:px-8">
        <a href="{{ route('laundry-sepatu') }}" class="text-gray-600 hover:text-brand-600 flex items-center gap-1.5 text-sm font-semibold">
            <i class='bx bx-arrow-back text-xl'></i>
            <span class="hidden sm:inline">Kembali ke LKClean</span>
        </a>
        <h1 class="font-bold text-gray-900 text-sm md:text-base tracking-tight">Status Pembayaran LKClean</h1>
        <a href="{{ route('lkclean.invoice', $order->order_code) }}" class="text-xs font-bold text-blue-700 hover:text-blue-800 flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-200">
            <i class='bx bx-download text-base'></i> <span class="hidden sm:inline">Invoice PDF</span>
        </a>
    </header>

    @if(session('success'))
    <div class="max-w-5xl w-full mx-auto px-4 mt-4">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="max-w-5xl w-full mx-auto px-4 mt-4">
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm font-semibold px-4 py-3 rounded-xl">
            {{ session('error') }}
        </div>
    </div>
    @endif

    @if($order->payment_status === 'success')
    <main class="flex-grow flex flex-col items-center justify-center px-4 py-10">
        <div class="w-full max-w-lg bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8 text-center">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-5">
                <i class='bx bx-check text-5xl'></i>
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-1">Pembayaran Lunas!</h2>
            <p class="text-sm text-gray-600 mb-1">Pesanan atas nama <strong>{{ $order->customer_name }}</strong></p>
            <p class="text-xs font-mono text-gray-400 mb-5">No. Invoice: #{{ $order->order_code }}</p>

            <div class="bg-blue-50 border border-blue-100 text-blue-800 rounded-xl p-4 mb-5 text-xs sm:text-sm text-left">
                <strong>Terima kasih sudah mempercayakan sepatumu di LKClean!</strong><br>
                @if($order->customer_email)
                    Invoice PDF resmi sudah kami kirim ke email <strong>{{ $order->customer_email }}</strong>. Kamu juga bisa langsung mengunduh atau mencetak invoice di bawah ini.
                @else
                    Silakan unduh atau simpan PDF Invoice resmi LKClean di bawah ini sebagai bukti transaksi &amp; garansi layanan.
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                <a href="{{ route('lkclean.invoice', $order->order_code) }}"
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-sm shadow-sm">
                    <i class='bx bx-download text-lg'></i> Download Invoice PDF
                </a>
                <a href="https://wa.me/628567354046?text={{ $waConfirmMsg }}" target="_blank"
                   class="w-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-sm shadow-sm">
                    <i class='bx bxl-whatsapp text-lg'></i> Hubungi Admin WA
                </a>
            </div>

            <a href="{{ route('laundry-sepatu') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800 underline">
                Kembali ke Halaman LKClean
            </a>
        </div>
    </main>

    @elseif($order->payment_status === 'cancelled')
    <main class="flex-grow flex flex-col items-center justify-center px-4 py-10">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8 text-center">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class='bx bx-x text-4xl'></i>
            </div>
            <h2 class="text-xl font-black text-gray-900 mb-2">Pesanan Dibatalkan</h2>
            <p class="text-xs sm:text-sm text-gray-500 mb-6">Pesanan #{{ $order->order_code }} telah dibatalkan.</p>
            <a href="{{ route('laundry-sepatu') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm">
                <i class='bx bx-arrow-back'></i> Buat Pesanan Baru
            </a>
        </div>
    </main>

    @else
    <main class="flex-grow max-w-5xl w-full mx-auto px-4 py-6 lg:py-8"
          x-data="{
              deadline: {{ $deadlineTs }},
              displayTime: '--:--:--',
              showCaraBayar: false,
              isChecking: false,
              startTimer() {
                  const tick = () => {
                      const diff = Math.max(0, this.deadline - Math.floor(Date.now() / 1000));
                      const h = String(Math.floor(diff / 3600)).padStart(2, '0');
                      const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                      const s = String(diff % 60).padStart(2, '0');
                      this.displayTime = h + ':' + m + ':' + s;
                  };
                  tick();
                  setInterval(tick, 1000);
              },
              async checkStatus() {
                  this.isChecking = true;
                  try {
                      const res = await fetch('{{ route('lkclean.payment.status', $order->order_code) }}');
                      const data = await res.json();
                      if (data.payment_status !== 'pending') {
                          window.location.reload();
                          return;
                      }
                      alert('Pembayaran masih menunggu verifikasi Admin. Jika sudah scan QRIS, silakan klik Konfirmasi Pembayaran via WA.');
                  } catch (e) {
                      alert('Gagal memeriksa status, silakan coba lagi.');
                  } finally {
                      this.isChecking = false;
                  }
              }
          }"
          x-init="startTimer()">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Billing Summary & Actions --}}
            <div class="lg:col-span-7 space-y-4">
                {{-- Timer Bar --}}
                <div class="bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-semibold text-gray-500">Selesaikan pembayaran sebelum</p>
                        <p class="text-xs sm:text-sm font-bold text-gray-900">{{ $deadlineLabel }}</p>
                    </div>
                    <div class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 font-mono font-black text-sm flex items-center gap-1.5">
                        <i class='bx bx-time-five'></i>
                        <span x-text="displayTime"></span>
                    </div>
                </div>

                {{-- Main Order Summary Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span>
                            Menunggu Pembayaran
                        </span>
                        <span class="text-xs font-mono font-bold text-gray-500">#{{ $order->order_code }}</span>
                    </div>

                    <div class="p-5">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Total Tagihan</p>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="text-3xl font-black text-blue-700">{{ $totalFormatted }}</span>
                                <button type="button"
                                        onclick="navigator.clipboard.writeText('{{ $order->total_amount }}').then(() => alert('Nominal {{ $order->total_amount }} disalin!'))"
                                        class="text-blue-500 hover:text-blue-700 p-1 cursor-pointer" title="Salin Nominal">
                                    <i class='bx bx-copy text-xl'></i>
                                </button>
                            </div>
                            <span class="text-[11px] font-extrabold px-2.5 py-1 rounded-full bg-red-50 text-red-600 border border-red-100">
                                Hemat Rp {{ number_format($order->discount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="border-t border-gray-100 pt-3.5 space-y-2 text-xs sm:text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Pelanggan</span>
                                <span class="font-bold text-gray-900">{{ $order->customer_name }} ({{ $order->customer_phone }})</span>
                            </div>
                            @if($order->customer_address)
                            <div class="flex justify-between gap-4">
                                <span class="text-gray-500 shrink-0">Alamat</span>
                                <span class="font-medium text-gray-700 text-right">{{ $order->customer_address }}</span>
                            </div>
                            @endif
                            @foreach($order->lineItems() as $item)
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-semibold">{{ $item['package_name'] }} ({{ $item['quantity'] }} pasang)</span>
                                <span class="font-bold text-gray-900">Rp {{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>
                            @if(!empty($item['express_addon']))
                            <div class="flex justify-between pl-3 text-gray-500">
                                <span>+ Express 1 Hari ({{ $item['quantity'] }} psg)</span>
                                <span class="font-bold text-gray-800">Rp {{ number_format($item['express_price'], 0, ',', '.') }}</span>
                            </div>
                            @endif
                            @if(!empty($item['leather_addon']))
                            <div class="flex justify-between pl-3 text-gray-500">
                                <span>+ Leather &amp; Suede ({{ $item['quantity'] }} psg)</span>
                                <span class="font-bold text-gray-800">Rp {{ number_format($item['leather_price'], 0, ',', '.') }}</span>
                            </div>
                            @endif
                            @endforeach
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ $order->delivery_option }}</span>
                                <span class="font-bold {{ $order->delivery_fee > 0 ? 'text-blue-700' : 'text-gray-900' }}">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-100 pt-2 mt-1 font-extrabold text-gray-900">
                                <span>Total Tagihan</span>
                                <span class="text-blue-700">{{ $totalFormatted }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-5">
                            <a href="{{ route('lkclean.invoice', $order->order_code) }}"
                               class="w-full bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center justify-center gap-1.5 transition-colors">
                                <i class='bx bx-download text-base'></i> Download Invoice (QRIS)
                            </a>
                            <button type="button" @click="checkStatus()" :disabled="isChecking"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <i class='bx text-base' :class="isChecking ? 'bx-loader-alt bx-spin' : 'bx-refresh'"></i>
                                <span x-text="isChecking ? 'Memeriksa...' : 'Cek Status Bayar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Guidance Box --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-4 space-y-2 text-xs text-gray-600">
                    <div class="flex items-start gap-2">
                        <i class='bx bx-info-circle text-blue-500 text-base shrink-0 mt-0.5'></i>
                        <p>Bayar tepat sesuai nominal <strong>{{ $totalFormatted }}</strong> melalui QRIS LKTech di sebelah kanan.</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class='bx bx-info-circle text-emerald-500 text-base shrink-0 mt-0.5'></i>
                        <p>Setelah melakukan pembayaran, kirim bukti transfer via tombol <strong>Konfirmasi Pembayaran via WA</strong> agar Admin mengubah status Invoice menjadi <strong>LUNAS</strong>.</p>
                    </div>
                </div>

                <form action="{{ route('lkclean.payment.cancel', $order->order_code) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan #{{ $order->order_code }}?')"
                      class="text-center pt-1">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 underline cursor-pointer">
                        Batalkan Pesanan Ini
                    </button>
                </form>
            </div>

            {{-- Right Column: Sticky QRIS LKTech --}}
            <div class="lg:col-span-5 lg:sticky lg:top-20">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 text-center">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 font-extrabold text-sm text-gray-900">
                            <i class='bx bx-qr-scan text-blue-600 text-xl'></i> QRIS LKTech Indonesia
                        </span>
                        <button type="button" @click="showCaraBayar = true" class="text-xs font-bold text-blue-600 hover:underline cursor-pointer">
                            Cara Bayar?
                        </button>
                    </div>

                    <button type="button" onclick="openQrisModal()"
                            class="relative group mx-auto block rounded-2xl border-2 border-dashed border-blue-200 p-2 bg-white hover:border-blue-400 transition-all cursor-pointer">
                        <img src="{{ asset('images/Qris.jpeg') }}" alt="QRIS LKTech Indonesia" class="w-60 sm:w-64 h-auto mx-auto rounded-xl">
                        <span class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-blue-600">
                            <i class='bx bx-expand'></i> Tap untuk Perbesar QRIS
                        </span>
                    </button>

                    <p class="text-[11px] text-gray-500 mt-3 mb-4">
                        Mendukung BCA, Mandiri, BNI, BRI, Jago, GoPay, OVO, DANA, ShopeePay &amp; LinkAja.
                    </p>

                    <a href="https://wa.me/628567354046?text={{ $waConfirmMsg }}" target="_blank"
                       class="w-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-sm shadow-md">
                        <i class='bx bxl-whatsapp text-xl'></i> Konfirmasi Pembayaran via WA
                    </a>
                </div>
            </div>
        </div>

        {{-- Cara Bayar Modal --}}
        <div x-show="showCaraBayar" x-cloak @click.self="showCaraBayar = false"
             class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
                <button type="button" @click="showCaraBayar = false" style="top: 12px; right: 12px;" class="absolute text-gray-400 hover:text-gray-700 cursor-pointer">
                    <i class='bx bx-x text-2xl'></i>
                </button>
                <h3 class="font-bold text-base text-gray-900 mb-3 flex items-center gap-2">
                    <i class='bx bx-help-circle text-blue-600 text-xl'></i> Cara Bayar via QRIS LKTech
                </h3>
                <ol class="space-y-2.5 text-xs sm:text-sm text-gray-600 list-decimal pl-5">
                    <li>Buka aplikasi mobile banking atau e-wallet (BCA, Mandiri, GoPay, OVO, DANA, ShopeePay, dll).</li>
                    <li>Pilih menu <strong>Scan / Bayar QRIS</strong> lalu arahkan ke QRIS LKTech.</li>
                    <li>Pastikan merchant bertuliskan <strong>LKTech</strong> dan masukkan nominal <strong>{{ $totalFormatted }}</strong>.</li>
                    <li>Selesaikan transaksi, simpan bukti bayar, lalu klik <strong>Konfirmasi Pembayaran via WA</strong>.</li>
                </ol>
            </div>
        </div>
    </main>

    {{-- QRIS Enlarge Modal --}}
    <div id="qrisModal" class="qris-modal-overlay" onclick="if(event.target.id==='qrisModal') closeQrisModal()">
        <div class="qris-modal-content">
            <button type="button" onclick="closeQrisModal()" style="top: 12px; right: 12px;" class="absolute w-8 h-8 rounded-full bg-gray-100 text-gray-600 hover:bg-red-500 hover:text-white font-bold cursor-pointer">&times;</button>
            <h4 class="font-extrabold text-sm text-gray-900 mb-2">Scan QRIS LKTech</h4>
            <img src="{{ asset('images/Qris.jpeg') }}" alt="QRIS LKTech" class="w-64 h-auto mx-auto rounded-xl border border-gray-200 mb-3">
            <p class="text-xs text-gray-600 mb-3">Nominal: <strong class="text-blue-700">{{ $totalFormatted }}</strong></p>
            <a href="https://wa.me/628567354046?text={{ $waConfirmMsg }}" target="_blank"
               class="block w-full bg-[#25D366] text-white font-bold text-xs py-2.5 rounded-xl mb-2">
                Kirim Bukti Transfer via WA
            </a>
            <button type="button" onclick="closeQrisModal()" class="text-xs text-gray-500 underline cursor-pointer">Tutup</button>
        </div>
    </div>

    <script>
        function openQrisModal() {
            document.getElementById('qrisModal').style.display = 'flex';
        }
        function closeQrisModal() {
            document.getElementById('qrisModal').style.display = 'none';
        }
    </script>
    @endif
</body>
</html>
