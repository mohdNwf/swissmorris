<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
</head>
<body style="margin:0;background:#f6f5f3;font-family:Arial, Helvetica, sans-serif;color:#1f2937;-webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f5f3;padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e7e5e4;">
                    <tr>
                        <td style="background:#1c1917;padding:32px;color:#ffffff;text-align:center;">
                            <p style="margin:0 0 6px;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#d6d3d1;">
                                {{ config('app.name') }}
                            </p>
                            <h1 style="margin:0;font-size:22px;line-height:1.3;font-weight:700;">@yield('header_title')</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px;font-size:15px;line-height:1.7;color:#374151;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#fafaf9;border-top:1px solid #e7e5e4;text-align:center;color:#78716c;font-size:12px;line-height:1.5;">
                            <p style="margin:0;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
