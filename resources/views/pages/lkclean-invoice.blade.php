<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order_code }} - LKClean</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 9mm 11mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 7.8pt;
            color: #111827;
            margin: 0;
            padding: 0;
            line-height: 1.25;
        }
        .invoice-frame {
            border: 1.4px solid #111827;
            width: 420px;
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
        }
        .top-title-bar {
            text-align: center;
            font-size: 11.5pt;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 4px 8px;
            border-bottom: 1.2px solid #111827;
            color: #003b8e;
            background-color: #f8fbff;
        }
        .section-pad {
            padding: 6px 10px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-name {
            font-size: 9.8pt;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .brand-sub {
            font-size: 7.2pt;
            color: #334155;
            line-height: 1.26;
        }
        .meta-box-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .meta-label {
            font-size: 7.5pt;
            color: #475569;
            padding: 1px 4px 1px 0;
            width: 34%;
            vertical-align: top;
        }
        .meta-val {
            font-size: 7.5pt;
            font-weight: 700;
            color: #0f172a;
            padding: 1px 0;
            text-align: right;
            vertical-align: top;
        }
        .status-pill {
            display: inline-block;
            padding: 1px 5px;
            font-size: 6.8pt;
            font-weight: 800;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .status-paid {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* Items Table (Partner Style: bold horizontal header lines) */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 7px;
        }
        .items-table th {
            border-top: 1.3px solid #111827;
            border-bottom: 1.3px solid #111827;
            padding: 4px 6px;
            font-size: 7.8pt;
            font-weight: 800;
            color: #111827;
            background-color: #f8fafc;
        }
        .items-table td {
            padding: 3.5px 6px;
            font-size: 7.6pt;
            color: #1f2937;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .items-spacer td {
            height: 6px;
            padding: 0;
            border-bottom: 1.2px solid #111827;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 3px 6px;
            font-size: 7.7pt;
        }
        .total-row td {
            border-top: 1.1px solid #cbd5e1;
            border-bottom: 1.3px solid #111827;
            padding-top: 4.5px;
            padding-bottom: 4.5px;
            font-size: 9.2pt;
            font-weight: 800;
            color: #003b8e;
            background-color: #f8fbff;
        }

        /* Bottom Payment & QRIS 2-Column */
        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }
        .payment-left {
            width: 62%;
            vertical-align: top;
            padding: 7px 9px;
        }
        .payment-right {
            width: 38%;
            vertical-align: middle;
            text-align: center;
            padding: 6px 8px;
            border-left: 1px solid #e2e8f0;
        }
        .pay-heading {
            font-size: 7.8pt;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2.5px;
        }
        .pay-info-line {
            font-size: 7pt;
            color: #334155;
            margin-bottom: 1.8px;
            line-height: 1.25;
        }
        .qris-box {
            display: inline-block;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 3px;
            background: #ffffff;
        }
        .footer-quote {
            border-top: 1.2px solid #111827;
            text-align: center;
            padding: 4px 8px;
            font-size: 7pt;
            font-style: italic;
            color: #334155;
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
@php
    $logoPath = public_path('images/lkclean/logo-lkclean.png');
    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

    $qrisPath = public_path('images/Qris.jpeg');
    $qrisBase64 = file_exists($qrisPath)
        ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($qrisPath))
        : null;

    $deliveryShort = str_contains($order->delivery_option, '> 2 km')
        ? 'Pickup > 2 km'
        : (str_contains($order->delivery_option, 'Pickup & Delivery (') ? $order->delivery_option : (str_contains($order->delivery_option, '< 2 km') ? 'Pickup < 2 km (Gratis)' : 'Antar Sendiri (Gratis)'));
@endphp

    <div class="invoice-frame">
        <div class="top-title-bar">INVOICE</div>

        <div class="section-pad" style="padding: 6px 10px 0;">
            {{-- Top Header: Workshop Info + LKClean Logo --}}
            <table class="header-table">
                <tr>
                    <td style="width: 68%; vertical-align: top;">
                        <div class="brand-name">LKClean – Premium Shoe Laundry</div>
                        <div class="brand-sub">
                            Villa Mutiara 1 Sektor 2 BLOK i-18 No. 03<br>
                            Mekarwangi, Tanah Sereal – Bogor 16168<br>
                            WhatsApp: <strong>0856-7354-046</strong><br>
                            <a href="https://lktech.online/laundry-sepatu" style="color: #2563eb; text-decoration: underline;">https://lktech.online/laundry-sepatu</a>
                        </div>
                    </td>
                    <td style="width: 32%; text-align: right; vertical-align: top;">
                        @if($logoBase64)
                            <img src="{{ $logoBase64 }}" alt="LKClean Logo" style="height: 82px; width: auto;">
                        @else
                            <div style="font-size: 14pt; font-weight: 800; color: #003b8e;">LKClean</div>
                        @endif
                    </td>
                </tr>
            </table>

            {{-- 2-Column: Bill To + Invoice Meta --}}
            <table class="meta-box-table">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 8px;">
                        <div style="font-weight: 800; font-size: 7.8pt; color: #0f172a; margin-bottom: 1.5px;">Bill To :</div>
                        <div style="font-size: 8.4pt; font-weight: 700; color: #111827;">{{ $order->customer_name }}</div>
                        <div style="font-size: 7.3pt; color: #334155;">WA: {{ $order->customer_phone }}</div>
                        @if($order->customer_address)
                            <div style="font-size: 7.3pt; color: #475569; margin-top: 1px;">{{ $order->customer_address }}</div>
                        @endif
                        @if($order->notes)
                            <div style="font-size: 7pt; color: #64748b; margin-top: 1px;"><em>Catatan: {{ $order->notes }}</em></div>
                        @endif
                    </td>
                    <td style="width: 50%; vertical-align: top;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td class="meta-label">Invoice</td>
                                <td class="meta-val">#{{ $order->order_code }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Date</td>
                                <td class="meta-val">{{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : now()->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Customer Id</td>
                                <td class="meta-val">{{ $order->customer_id ? 'CUST-' . str_pad((string)$order->customer_id, 4, '0', STR_PAD_LEFT) : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="meta-label">Status</td>
                                <td class="meta-val">
                                    @if($order->payment_status === 'success')
                                        <span class="status-pill status-paid">LUNAS</span>
                                    @elseif($order->payment_status === 'cancelled')
                                        <span class="status-pill status-cancelled">BATAL</span>
                                    @else
                                        <span class="status-pill status-pending">BELUM BAYAR</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Service Items Table --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">Qty</th>
                    <th style="width: 52%; text-align: left;">Services</th>
                    <th style="width: 19%; text-align: right;">Price</th>
                    <th style="width: 21%; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->lineItems() as $item)
                <tr>
                    <td style="text-align: center; font-weight: 700;">{{ $item['quantity'] }}</td>
                    <td>
                        <strong>{{ $item['package_name'] }}</strong>
                        <span style="font-size: 7.5pt; color: #059669;">(Promo Hemat Rp 10.000/psg)</span>
                    </td>
                    <td style="text-align: right;">Rp {{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700;">Rp {{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }}</td>
                </tr>

                @if(!empty($item['express_addon']))
                <tr>
                    <td style="text-align: center; font-weight: 700;">{{ $item['quantity'] }}</td>
                    <td style="padding-left: 14px;">&bull; Express 1 Hari ({{ $item['package_name'] }}) <span style="font-size: 7.5pt; color: #64748b;">(Selesai 1 hari)</span></td>
                    <td style="text-align: right;">Rp 15.000</td>
                    <td style="text-align: right; font-weight: 700;">Rp {{ number_format($item['express_price'], 0, ',', '.') }}</td>
                </tr>
                @endif

                @if(!empty($item['leather_addon']))
                <tr>
                    <td style="text-align: center; font-weight: 700;">{{ $item['quantity'] }}</td>
                    <td style="padding-left: 14px;">&bull; Leather &amp; Suede Treatment ({{ $item['package_name'] }}) <span style="font-size: 7.5pt; color: #64748b;">(Bahan khusus)</span></td>
                    <td style="text-align: right;">Rp 15.000</td>
                    <td style="text-align: right; font-weight: 700;">Rp {{ number_format($item['leather_price'], 0, ',', '.') }}</td>
                </tr>
                @endif
                @endforeach

                @php
                    $deliveryQty = ($order->delivery_fee >= 10000 && $order->delivery_fee % 10000 === 0)
                        ? (int) ($order->delivery_fee / 10000)
                        : 1;
                    $deliveryUnitPrice = $deliveryQty > 0 ? (int) round($order->delivery_fee / $deliveryQty) : $order->delivery_fee;
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 700;">{{ $deliveryQty }}</td>
                    <td>
                        Fee delivery <span style="font-size: 7.5pt; color: #64748b;">({{ $deliveryShort }})</span>
                    </td>
                    <td style="text-align: right;">Rp {{ number_format($deliveryUnitPrice, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: 700;">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
                </tr>

                <tr class="items-spacer">
                    <td colspan="4"></td>
                </tr>
            </tbody>
        </table>

        {{-- Subtotal & TOTAL --}}
        <table class="summary-table">
            <tr>
                <td style="width: 55%; font-size: 7.8pt; color: #64748b;">
                    Total Hemat Promo: <strong style="color: #dc2626;">Rp {{ number_format($order->discount, 0, ',', '.') }}</strong>
                </td>
                <td style="width: 23%; text-align: right; color: #475569; font-weight: 600;">Subtotal Layanan</td>
                <td style="width: 22%; text-align: right; font-weight: 700; color: #111827;">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($order->delivery_fee > 0)
            <tr>
                <td></td>
                <td style="text-align: right; color: #475569; font-weight: 600;">Fee Delivery</td>
                <td style="text-align: right; font-weight: 700; color: #111827;">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td style="font-size: 8pt; font-weight: 600; color: #334155;">
                    Metode: {{ $order->payment_method }} Official LKTech
                </td>
                <td style="text-align: right;">TOTAL</td>
                <td style="text-align: right;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>

        {{-- Payment Info (Left) + QRIS LKTech (Right) --}}
        <table class="payment-table">
            <tr>
                <td class="payment-left">
                    <div class="pay-heading">Pembayaran via QRIS Resmi LKTech :</div>
                    <div class="pay-info-line">
                        1. Buka aplikasi m-Banking (BCA, Mandiri, BNI, BRI, Jago, CIMB) atau e-Wallet (GoPay, OVO, DANA, ShopeePay, LinkAja).
                    </div>
                    <div class="pay-info-line">
                        2. Pilih menu <strong>Scan / QRIS</strong> dan scan kode QR di samping kanan invoice ini.
                    </div>
                    <div class="pay-info-line">
                        3. Pastikan nominal sesuai total tagihan (<strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>).
                    </div>
                    <div class="pay-info-line" style="margin-top: 5px;">
                        <strong>Konfirmasi Bukti Transfer (WhatsApp):</strong><br>
                        0856-7354-046 &bull; Sertakan No. Invoice <strong>#{{ $order->order_code }}</strong>
                    </div>
                    @if($order->payment_status === 'success' && $order->paid_at)
                    <div style="margin-top: 4px; padding: 3px 5px; background: #ecfdf5; border: 1px solid #86efac; border-radius: 4px; font-size: 5.7pt; color: #166534; font-weight: 700; white-space: nowrap;">
                        PEMBAYARAN DITERIMA &amp; LUNAS ({{ $order->paid_at->format('d/m/Y H:i') }} WIB)
                    </div>
                    @endif
                </td>
                <td class="payment-right">
                    @if($qrisBase64)
                        <div class="qris-box">
                            <img src="{{ $qrisBase64 }}" alt="QRIS LKTech" style="width: 108px; height: auto; display: block;">
                        </div>
                    @else
                        <div style="padding: 20px; border: 1px dashed #94a3b8; font-size: 9pt;">QRIS LKTech</div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="footer-quote">
            Thank you for trusting your dirty shoes to LKClean – Shoes Laundry Be Happy by LKTech Indonesia
        </div>
    </div>
</body>
</html>
