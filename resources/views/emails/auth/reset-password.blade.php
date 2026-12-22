<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Reset Password - Smart Student Planner</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FFFFFF; font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif; color: #1E293B;">
    @php
        $logoPath = public_path('assets/logo/SSP-Main-Logo.png');
        $logoSrc = (isset($message) && file_exists($logoPath))
            ? $message->embed($logoPath)
            : asset('assets/logo/SSP-Main-Logo.png');
    @endphp

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FFFFFF;">
        <tr>
            <td align="center" style="padding: 32px 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 580px; text-align: left;">
                    {{-- Logo Header --}}
                    <tr>
                        <td align="center" style="padding-bottom: 24px;">
                            <img src="{{ $logoSrc }}" alt="Smart Student Planner" style="height: 54px; width: auto; display: block;">
                        </td>
                    </tr>

                    {{-- Title --}}
                    <tr>
                        <td style="padding-bottom: 18px;">
                            <h1 style="margin: 0; font-size: 24px; line-height: 1.3; font-weight: 700; color: #163A70;">
                                Permintaan Reset Password
                            </h1>
                        </td>
                    </tr>

                    {{-- Greeting & Body --}}
                    <tr>
                        <td style="font-size: 15px; line-height: 1.65; color: #334155; padding-bottom: 14px;">
                            Halo <strong>{{ $displayName }}</strong>,
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px; line-height: 1.65; color: #334155; padding-bottom: 24px;">
                            Kami menerima permintaan untuk mereset password akun Smart Student Planner Anda. Untuk mengatur ulang password, silakan klik tombol di bawah ini.
                        </td>
                    </tr>

                    {{-- CTA Button --}}
                    <tr>
                        <td align="center" style="padding-bottom: 26px;">
                            <a
                                href="{{ $resetUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="display: inline-block; background-color: #163A70; color: #FFFFFF; font-size: 15px; font-weight: 700; text-decoration: none; padding: 13px 28px; border-radius: 6px;"
                            >
                                Reset password
                            </a>
                        </td>
                    </tr>

                    {{-- Expiry Info --}}
                    <tr>
                        <td style="font-size: 14px; line-height: 1.65; color: #334155; padding-bottom: 16px;">
                            Link ini hanya berlaku hingga : <strong>{{ $expiresAt }}</strong>. Untuk meminta reset password baru, klik
                            <a href="{{ $requestNewUrl }}" style="color: #38B6A0; font-weight: 600; text-decoration: underline;">di sini</a>.
                        </td>
                    </tr>

                    {{-- Security Notice --}}
                    <tr>
                        <td style="font-size: 14px; line-height: 1.65; color: #334155; padding-bottom: 24px;">
                            Jika Anda tidak merasa meminta reset password ini, silakan abaikan email ini atau hubungi
                            <a href="mailto:{{ $supportEmail }}" style="color: #163A70; font-weight: 600; text-decoration: underline;">{{ $supportEmail }}</a>
                            segera.
                        </td>
                    </tr>

                    {{-- Sign-off --}}
                    <tr>
                        <td style="font-size: 14px; line-height: 1.65; color: #334155; padding-bottom: 20px;">
                            Terima kasih!<br>
                            <strong>Tim Smart Student Planner</strong>
                        </td>
                    </tr>

                    {{-- SSP Gradient Divider Bar --}}
                    <tr>
                        <td style="padding-bottom: 16px;">
                            <div style="height: 6px; width: 100%; border-radius: 999px; background: linear-gradient(90deg, #163A70 0%, #38B6A0 70%, #F2B84B 100%); background-color: #163A70;"></div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="font-size: 12px; line-height: 1.6; color: #64748B;">
                            Butuh bantuan? Hubungi kami melalui
                            <a href="mailto:{{ $supportEmail }}" style="color: #163A70; text-decoration: underline;">{{ $supportEmail }}</a><br>
                            Dikirim oleh <span style="color: #38B6A0; font-weight: 600;">Smart Student Planner</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
