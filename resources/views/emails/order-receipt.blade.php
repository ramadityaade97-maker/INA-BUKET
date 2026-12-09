<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Pesanan {{ $order->order_code }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f8efed;font-family:Arial,Helvetica,sans-serif;color:#2d3a32;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8efed;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background-color:#fffdf9;border:1px solid #ecdedd;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 28px 20px 28px;background-color:#fbf7f2;border-bottom:1px solid #ecdedd;">
                            <p style="margin:0 0 6px 0;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#b76e79;">{{ $brandName }}</p>
                            <h1 style="margin:0 0 10px 0;font-size:26px;line-height:1.3;color:#2d3a32;font-weight:700;">Terima kasih, {{ $order->customer_name }}.</h1>
                            <p style="margin:0;font-size:15px;line-height:1.7;color:#5a5a5a;">
                                Pesananmu sudah kami terima dan tercatat. Berikut nota ringkas pesananmu.
                                Admin akan mengonfirmasi ketersediaan, harga final, dan jadwal pengerjaan melalui WhatsApp.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px 28px 8px 28px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.6;">
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;width:170px;vertical-align:top;">Kode pesanan</td>
                                    <td style="padding:10px 0;color:#2d3a32;font-weight:700;vertical-align:top;">{{ $order->order_code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Status</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">Menunggu konfirmasi</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Produk</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">{{ $receipt['product'] }} ({{ $receipt['quantity'] }} buket)</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Tanggal acara</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">{{ $receipt['event_date'] ?? 'Belum ditentukan' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Perkiraan anggaran</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">{{ $receipt['budget'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Pengambilan</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">{{ $receipt['delivery'] }}</td>
                                </tr>
                                @if (! empty($receipt['address']))
                                    <tr>
                                        <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Alamat</td>
                                        <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">{{ $receipt['address'] }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Nomor WhatsApp</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;">{{ $order->whatsapp_display }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#7a6f6a;border-top:1px solid #f0e6e5;vertical-align:top;">Detail desain</td>
                                    <td style="padding:10px 0;color:#2d3a32;border-top:1px solid #f0e6e5;vertical-align:top;white-space:pre-line;">{{ $receipt['notes'] }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 28px 24px 28px;">
                            <div style="padding:16px 18px;background-color:#f8efed;border-radius:10px;border:1px solid #ecdedd;">
                                <p style="margin:0 0 8px 0;font-size:14px;line-height:1.7;color:#5a5a5a;">
                                    <strong style="color:#2d3a32;">Langkah berikutnya:</strong> konfirmasi pesananmu ke admin melalui WhatsApp agar kami bisa memastikan ketersediaan dan total harga.
                                </p>
                                @if (! empty($receipt['whatsapp_url']))
                                    <p style="margin:0;">
                                        <a href="{{ $receipt['whatsapp_url'] }}" style="display:inline-block;background-color:#b76e79;color:#ffffff;text-decoration:none;padding:11px 18px;border-radius:999px;font-size:14px;font-weight:700;">Konfirmasi via WhatsApp</a>
                                    </p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 28px 26px 28px;border-top:1px solid #ecdedd;background-color:#fffdf9;">
                            <p style="margin:0;font-size:12px;line-height:1.7;color:#8a7f79;">
                                Ini adalah nota otomatis dari {{ $brandName }}. Harga final dapat menyesuaikan desain, ukuran, dan ketersediaan bunga.
                                Jika kamu tidak merasa melakukan pemesanan ini, abaikan email ini atau hubungi admin {{ $brandName }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
