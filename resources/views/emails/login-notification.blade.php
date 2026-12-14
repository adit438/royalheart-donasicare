<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Login - DonasiCare</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:30px 15px;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background-color:#0b2545; color:#ffffff; padding:24px 30px; text-align:center;">
                            <h1 style="margin:0; font-size:22px;">DonasiCare</h1>
                            <p style="margin:6px 0 0; font-size:13px; color:#cbd5e1;">Notifikasi Keamanan Login</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 12px; font-size:15px;">Halo <strong>{{ $user->name }}</strong>,</p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.6; color:#4b5563;">
                                Akun DonasiCare Anda baru saja berhasil masuk menggunakan Google Sign-In. Berikut detail aktivitas login:
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #e5e7eb; border-radius:8px; border-collapse:collapse; margin-bottom:20px; font-size:13px;">
                                <tr style="background-color:#f9fafb;">
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280; width:35%;">Email Akun</td>
                                    <td style="border-bottom:1px solid #e5e7eb; font-weight:bold;">{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Waktu Login</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">{{ $loginAt }}</td>
                                </tr>
                                <tr style="background-color:#f9fafb;">
                                    <td style="border-bottom:1px solid #e5e7eb; color:#6b7280;">Alamat IP</td>
                                    <td style="border-bottom:1px solid #e5e7eb;">{{ $ipAddress }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;">Perangkat / Browser</td>
                                    <td>{{ \Illuminate\Support\Str::limit($userAgent, 90) }}</td>
                                </tr>
                            </table>

                            <p style="margin:0; font-size:13px; color:#6b7280; line-height:1.5;">
                                Jika ini memang Anda, silakan abaikan email ini. Jika bukan Anda, segera hubungi tim DonasiCare.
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
