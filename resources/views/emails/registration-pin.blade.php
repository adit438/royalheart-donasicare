<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode PIN Verifikasi Akun - DonasiCare</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:30px 15px;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background-color:#0b2545; color:#ffffff; padding:24px 30px; text-align:center;">
                            <h1 style="margin:0; font-size:22px;">DonasiCare</h1>
                            <p style="margin:6px 0 0; font-size:13px; color:#cbd5e1;">Verifikasi Pembuatan Akun Baru</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px; text-align:center;">
                            <p style="margin:0 0 12px; font-size:15px; text-align:left;">Halo <strong>{{ $name }}</strong>,</p>
                            <p style="margin:0 0 24px; font-size:14px; line-height:1.6; color:#4b5563; text-align:left;">
                                Gunakan kode PIN 6 digit berikut untuk menyelesaikan pembuatan akun Anda di DonasiCare:
                            </p>

                            <div style="display:inline-block; background-color:#fff7ed; border:2px dashed #ff6b1a; border-radius:10px; padding:16px 32px; margin-bottom:24px;">
                                <span style="font-size:32px; font-weight:bold; letter-spacing:8px; color:#ff6b1a;">{{ $pin }}</span>
                            </div>

                            <p style="margin:0; font-size:13px; color:#6b7280; line-height:1.5;">
                                Kode PIN ini berlaku selama <strong>{{ $expiresMinutes }} menit</strong>. Jangan bagikan kode ini kepada siapa pun.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f9fafb; padding:16px 30px; text-align:center; font-size:12px; color:#6b7280; border-top:1px solid #e5e7eb;">
                            &copy; {{ date('Y') }} DonasiCare. Email otomatis, mohon tidak membalas.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
