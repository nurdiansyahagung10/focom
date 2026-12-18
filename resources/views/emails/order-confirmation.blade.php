<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pesanan #{{ $order->order_number }}</title>
</head>
<body style="margin:0; padding:24px; background-color:#F5EFE5; font-family:'Plus Jakarta Sans', Arial, sans-serif; color:#1A1917;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:600px; margin:0 auto; background-color:#FFFDF9; border:1px solid #DFD5C5; border-radius:20px; overflow:hidden;">
        <tr>
            <td style="background-color:#181A18; padding:24px 32px; color:#F5EFE5;">
                <p style="margin:0; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#DED1BC;">FreshMart Indonesia</p>
                <h1 style="margin:8px 0 0; font-size:22px; font-weight:600;">Terima kasih atas pesanan Anda!</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:28px 32px;">
                <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#686259;">
                    Halo <strong style="color:#1A1917;">{{ $order->shipping_recipient }}</strong>, pesanan buah segar Anda telah kami terima dan sedang disiapkan di hub sortir FreshMart.
                </p>

                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#F5EFE5; border:1px solid #DFD5C5; border-radius:14px; padding:16px; margin-bottom:20px;">
                    <tr>
                        <td style="font-size:12px; color:#686259; padding:4px 0;">Nomor Pesanan</td>
                        <td align="right" style="font-size:13px; font-weight:600; color:#1A1917; font-family:monospace;">{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px; color:#686259; padding:4px 0;">Status</td>
                        <td align="right" style="font-size:13px; font-weight:600; color:#1A1917;">{{ $order->status->label() }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px; color:#686259; padding:4px 0;">Pengiriman</td>
                        <td align="right" style="font-size:13px; color:#1A1917;">{{ $order->shipping_method->label() }}</td>
                    </tr>
                </table>

                <h2 style="margin:0 0 12px; font-size:14px; font-weight:600; color:#1A1917;">Rincian Produk</h2>
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-top:1px solid #DFD5C5; margin-bottom:20px;">
                    @foreach ($order->items as $item)
                        <tr>
                            <td style="padding:10px 0; border-bottom:1px solid #DFD5C5; font-size:13px; color:#1A1917;">
                                {{ $item->product_name_snapshot }}
                                <span style="color:#686259;">&times; {{ $item->quantity }}</span>
                            </td>
                            <td align="right" style="padding:10px 0; border-bottom:1px solid #DFD5C5; font-size:13px; font-weight:600; color:#1A1917;">
                                {{ \App\Support\Currency::formatIdr($item->line_total) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="padding:10px 0 4px; font-size:13px; color:#686259;">Ongkos Kirim</td>
                        <td align="right" style="padding:10px 0 4px; font-size:13px; color:#1A1917;">{{ \App\Support\Currency::formatIdr($order->shipping_cost) }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0 0; font-size:15px; font-weight:700; color:#1A1917;">Total Pembayaran</td>
                        <td align="right" style="padding:6px 0 0; font-size:15px; font-weight:700; color:#1A1917;">{{ \App\Support\Currency::formatIdr($order->total) }}</td>
                    </tr>
                </table>

                <p style="margin:0 0 24px; text-align:center;">
                    <a href="{{ route('orders.show', $order) }}" style="display:inline-block; background-color:#181A18; color:#F5EFE5; text-decoration:none; padding:12px 24px; border-radius:999px; font-size:13px; font-weight:600;">
                        Lacak Pesanan Saya &rarr;
                    </a>
                </p>

                <p style="margin:0; font-size:12px; color:#686259; border-top:1px solid #DFD5C5; padding-top:16px;">
                    FreshMart &middot; Jakarta Selatan, Indonesia &middot; Garansi kesegaran 24 jam.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
