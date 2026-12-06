<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $order->payment_status === 'success' ? 'Invoice Lunas' : 'Tagihan LKClean' }} - #{{ $order->order_code }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #334155; line-height: 1.5; background-color: #f8fafc; padding: 15px; margin: 0; }
        .container { max-width: 580px; margin: 0 auto; background: #ffffff; padding: 24px; border-radius: 10px; border: 1px solid #e2e8f0; }
        .header { text-align: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { color: #003b8e; margin: 0; font-size: 19px; font-weight: 800; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #0891b2; font-weight: 700; }
        .status { text-align: center; margin-bottom: 16px; }
        .badge { background-color: #10b981; color: #fff; padding: 4px 12px; border-radius: 999px; font-weight: bold; font-size: 11px; text-transform: uppercase; display: inline-block; }
        .badge.pending { background-color: #f59e0b; }
        .details { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 13px; }
        .details th { text-align: left; padding: 4px 0; color: #64748b; width: 155px; font-weight: normal; }
        .details td { padding: 4px 0; font-weight: 700; color: #0f172a; }
        .items { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 12px; }
        .items th { background-color: #f1f5f9; padding: 8px; text-align: left; border-bottom: 2px solid #cbd5e1; font-size: 11px; }
        .items td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .total-row td { font-weight: 800; font-size: 14px; color: #003b8e; border-top: 2px solid #cbd5e1; }
        .footer { text-align: center; color: #64748b; font-size: 12px; margin-top: 18px; border-top: 1px solid #e2e8f0; padding-top: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LKClean – Premium Shoe Laundry</h1>
            <p>Unit Usaha LKTech Indonesia • Tanah Sereal, Bogor</p>
        </div>

        <div class="status">
            @if($order->payment_status === 'success')
                <span class="badge">LUNAS / TERBAYAR</span>
            @else
                <span class="badge pending">MENUNGGU PEMBAYARAN QRIS</span>
            @endif
        </div>

        <p style="font-size: 13px; margin: 0 0 12px;">Halo <strong>{{ $order->customer_name }}</strong>,</p>
        <p style="font-size: 13px; margin: 0 0 16px;">
            @if($order->payment_status === 'success')
                Pembayaran pesanan laundry sepatu Anda telah kami terima. Invoice PDF resmi terlampir pada email ini.
            @else
                Terima kasih telah memesan layanan LKClean. Silakan selesaikan pembayaran melalui <strong>QRIS LKTech</strong> pada halaman pembayaran atau invoice terlampir.
            @endif
        </p>

        <table class="details">
            <tr><th>No. Invoice</th><td>#{{ $order->order_code }}</td></tr>
            <tr><th>Tanggal Order</th><td>{{ $order->created_at->format('d M Y, H:i') }} WIB</td></tr>
            <tr><th>No. WhatsApp</th><td>{{ $order->customer_phone }}</td></tr>
            <tr><th>Antar-Jemput</th><td>{{ $order->delivery_option }}</td></tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->lineItems() as $item)
                <tr>
                    <td><strong>{{ $item['package_name'] }}</strong></td>
                    <td style="text-align: center;">{{ $item['quantity'] }} psg</td>
                    <td style="text-align: right;">Rp {{ number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') }}</td>
                </tr>
                @if(!empty($item['express_addon']))
                <tr>
                    <td style="padding-left: 16px;">+ Express 1 Hari ({{ $item['package_name'] }})</td>
                    <td style="text-align: center;">{{ $item['quantity'] }}</td>
                    <td style="text-align: right;">Rp {{ number_format($item['express_price'], 0, ',', '.') }}</td>
                </tr>
                @endif
                @if(!empty($item['leather_addon']))
                <tr>
                    <td style="padding-left: 16px;">+ Leather &amp; Suede Treatment ({{ $item['package_name'] }})</td>
                    <td style="text-align: center;">{{ $item['quantity'] }}</td>
                    <td style="text-align: right;">Rp {{ number_format($item['leather_price'], 0, ',', '.') }}</td>
                </tr>
                @endif
                @endforeach
                <tr>
                    <td>Fee Delivery</td>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: right;">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="2">TOTAL TAGIHAN</td>
                    <td style="text-align: right;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            Ada pertanyaan atau ingin konfirmasi bukti transfer? Hubungi WA kami di <strong>0856-7354-046</strong>.<br>
            <em>Thank you for trusting your shoes to LKClean – Shoes Laundry Be Happy</em>
        </div>
    </div>
</body>
</html>
