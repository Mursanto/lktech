<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h2 class="text-base font-bold text-natural-900 tracking-tight leading-none">Order LKClean – Laundry Sepatu</h2>
                <p class="text-natural-500 text-[10px] mt-0.5">Kelola pesanan cuci sepatu, ongkir pickup &gt; 2 km, konfirmasi lunas QRIS, dan invoice PDF.</p>
            </div>
            <a href="{{ route('laundry-sepatu') }}" target="_blank"
               class="flex items-center gap-1.5 px-3 py-1.5 bg-cyan-600 rounded-lg text-white text-[11px] font-bold hover:bg-cyan-700 transition-all shadow-sm">
                <i class='bx bx-link-external text-sm'></i>
                Lihat Halaman LKClean
            </a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-natural-100/70 shadow-sm">
                <p class="text-[10px] font-bold text-natural-400 uppercase tracking-wider">Menunggu Pembayaran</p>
                <p class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-natural-100/70 shadow-sm">
                <p class="text-[10px] font-bold text-natural-400 uppercase tracking-wider">Pesanan Lunas</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['success'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-natural-100/70 shadow-sm">
                <p class="text-[10px] font-bold text-natural-400 uppercase tracking-wider">Total Pemasukan Lunas</p>
                <p class="text-2xl font-black text-blue-700 mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('lkclean-admin.index') }}" class="bg-white p-3 rounded-2xl shadow-sm border border-natural-100/70 flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode invoice, nama, atau WA..."
                   class="flex-1 min-w-[200px] bg-natural-50 border-none rounded-xl text-xs py-2 px-3 text-natural-700">
            <select name="status" onchange="this.form.submit()" class="bg-natural-50 border-none rounded-xl text-xs py-2 px-3 text-natural-700 font-semibold">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Lunas</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold hover:bg-brand-700">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('lkclean-admin.index') }}" class="text-xs font-semibold text-natural-500 hover:underline">Reset</a>
            @endif
        </form>

        {{-- Orders Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-natural-100/70 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-natural-50 border-b border-natural-100 text-[10px] font-bold uppercase text-natural-500">
                            <th class="px-4 py-3">Invoice / Tanggal</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Layanan &amp; Antar-Jemput</th>
                            <th class="px-4 py-3">Total &amp; Ongkir</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-natural-100">
                        @forelse($orders as $order)
                        <tr class="hover:bg-natural-50/50 align-top">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-mono font-bold text-blue-700">#{{ $order->order_code }}</div>
                                <div class="text-[10px] text-natural-400">{{ $order->created_at->format('d M Y H:i') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-natural-900">{{ $order->customer_name }}</div>
                                <div class="text-[11px] text-natural-600">{{ $order->customer_phone }}</div>
                                @if($order->customer_email)
                                    <div class="text-[10px] text-natural-400">{{ $order->customer_email }}</div>
                                @endif
                                @if($order->customer_address)
                                    <div class="text-[10px] text-natural-500 mt-0.5 max-w-xs">{{ $order->customer_address }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="space-y-1">
                                    @foreach($order->lineItems() as $item)
                                    <div>
                                        <span class="font-bold text-natural-900">{{ $item['package_name'] }} &times; {{ $item['quantity'] }} psg</span>
                                        @if(!empty($item['express_addon']))<span class="inline-block bg-amber-50 text-amber-700 px-1.5 py-0.5 rounded font-semibold text-[10px]">+Express</span>@endif
                                        @if(!empty($item['leather_addon']))<span class="inline-block bg-cyan-50 text-cyan-700 px-1.5 py-0.5 rounded font-semibold text-[10px]">+Leather/Suede</span>@endif
                                    </div>
                                    @endforeach
                                </div>
                                <div class="text-[10px] text-natural-500 mt-1">{{ $order->delivery_option }}</div>
                                @if($order->notes)
                                    <div class="text-[10px] text-natural-400 italic mt-0.5">"{{ $order->notes }}"</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-black text-sm text-blue-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-natural-400">Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</div>
                                @if($order->payment_status === 'pending')
                                <form action="{{ route('lkclean-admin.delivery-fee', $order) }}" method="POST" class="mt-1.5 flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="delivery_fee" value="{{ $order->delivery_fee }}" min="0" step="1000"
                                           class="w-24 text-[11px] border border-natural-200 rounded-lg px-2 py-1" title="Biaya Ongkir (Rp)">
                                    <button type="submit" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-bold" title="Update Ongkir">
                                        Ongkir
                                    </button>
                                </form>
                                @elseif($order->delivery_fee > 0)
                                    <div class="text-[10px] text-natural-500">Ongkir: Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($order->payment_status === 'success')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">LUNAS</span>
                                    @if($order->paid_at)
                                        <div class="text-[10px] text-natural-400 mt-0.5">{{ $order->paid_at->format('d/m/Y H:i') }}</div>
                                    @endif
                                @elseif($order->payment_status === 'cancelled')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-700">BATAL</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">PENDING</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-y-1.5">
                                <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                    <a href="{{ route('lkclean.invoice', $order->order_code) }}?preview=1" target="_blank"
                                       class="px-2.5 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg font-bold text-[11px] inline-flex items-center gap-1">
                                        <i class='bx bx-file'></i> Invoice
                                    </a>
                                    <a href="{{ route('lkclean.payment', $order->order_code) }}" target="_blank"
                                       class="px-2.5 py-1.5 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg font-bold text-[11px] inline-flex items-center gap-1">
                                        <i class='bx bx-qr-scan'></i> Bayar Page
                                    </a>
                                    @if($order->payment_status === 'pending')
                                    <form action="{{ route('lkclean-admin.mark-paid', $order) }}" method="POST" onsubmit="return confirm('Konfirmasi pesanan #{{ $order->order_code }} sudah LUNAS?')">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[11px] cursor-pointer">
                                            Tandai Lunas
                                        </button>
                                    </form>
                                    <form action="{{ route('lkclean-admin.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan #{{ $order->order_code }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg font-bold text-[11px] cursor-pointer">
                                            Batal
                                        </button>
                                    </form>
                                    @endif
                                    @if($order->customer_email)
                                    <form action="{{ route('lkclean-admin.resend-invoice', $order) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg font-bold text-[11px] cursor-pointer">
                                            Kirim Email
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-natural-400">Belum ada pesanan LKClean.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
            <div class="p-4 border-t border-natural-100">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
