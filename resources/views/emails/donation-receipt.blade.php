<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran Donasi - DonasiCare</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:30px 15px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background-color:#1e3a8a; color:#ffffff; padding:24px 30px; text-align:center;">
                            <h1 style="margin:0; font-size:22px; letter-spacing:0.5px;">DonasiCare</h1>
                            <p style="margin:6px 0 0; font-size:13px; color:#dbeafe;">Nota / Bukti Pembayaran Donasi Resmi (Midtrans)</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 12px; font-size:15px;">Halo <strong>{{ $donation->donor_name }}</strong>,</p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.6; color:#4b5563;">
                                Terima kasih atas kebaikan hati Anda. Pembayaran donasi Anda melalui <strong>Midtrans Payment Gateway</strong> telah kami terima dan berstatus <strong>LUNAS (SETTLEMENT)</strong>.
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #e5e7eb; border-radius:8px; border-collapse:collapse; margin-bottom:24px; font-size:14px;">
                                <tr style="background-color:#f9fafb;">
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280; width:42%;">Nomor Resi / Nota</td>
                                    <td style="border-bottom:1px solid #e5e7eb; font-weight:bold; color:#111827;">{{ $donation->receipt_number ?? $donation->donation_code }}</td>
                                </tr>
                                <tr>
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Order ID Midtrans</td>
                                    <td style="border-bottom:1px solid #e5e7eb; font-weight:bold;">{{ $donation->midtrans_order_id ?? $donation->donation_code }}</td>
                                </tr>
                                <tr style="background-color:#f9fafb;">
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Transaction ID</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">{{ $donation->midtrans_transaction_id ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Program Kampanye</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">{{ $donation->campaign->title ?? 'Donasi Umum DonasiCare' }}</td>
                                </tr>
                                <tr style="background-color:#f9fafb;">
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Nama Donatur</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">
                                        {{ $donation->donor_name }}
                                        @if($donation->is_anonymous)
                                            <span style="font-size:12px; color:#6b7280;">(Tampil sebagai Hamba Allah)</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Metode Pembayaran</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">{{ $donation->payment_channel ?? $donation->payment_method }}</td>
                                </tr>
                                <tr style="background-color:#f9fafb;">
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Tanggal Pembayaran</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">{{ ($donation->paid_at ?? $donation->updated_at)->format('d M Y, H:i') }} WIB</td>
                                </tr>
                                <tr>
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Status</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">
                                        <span style="display:inline-block; background-color:#dcfce7; color:#166534; font-weight:bold; padding:3px 10px; border-radius:999px; font-size:12px;">
                                            LUNAS / SETTLEMENT
                                        </span>
                                    </td>
                                </tr>
                                <tr style="background-color:#eff6ff;">
                                    <td style="color:#1e3a8a; font-weight:bold; font-size:15px;">Total Donasi</td>
                                    <td style="color:#1e3a8a; font-weight:bold; font-size:18px;">Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</td>
                                </tr>
                            </table>

                            @if($donation->message)
                                <div style="background-color:#f9fafb; border-left:4px solid #f59e0b; padding:12px 15px; margin-bottom:24px; font-size:13px; color:#4b5563;">
                                    <strong>Doa / Pesan Anda:</strong><br>
                                    "{{ $donation->message }}"
                                </div>
                            @endif

                            <div style="text-align:center; margin:25px 0 10px;">
                                <a href="{{ route('donate.receipt', $donation->donation_code) }}"
                                   style="display:inline-block; background-color:#1e3a8a; color:#ffffff; text-decoration:none; padding:12px 24px; border-radius:6px; font-weight:bold; font-size:14px;">
                                    Lihat &amp; Cetak Resi di Website
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f9fafb; padding:18px 30px; text-align:center; font-size:12px; color:#6b7280; border-top:1px solid #e5e7eb;">
                            Email ini dikirim otomatis oleh sistem DonasiCare. Simpan sebagai bukti donasi yang sah.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
