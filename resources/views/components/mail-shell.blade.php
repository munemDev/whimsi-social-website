@props(["title" => null])
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>{{ $title ?? brand('name') }}</title></head>
<body style="margin:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;color:#1d1b1c;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:24px 0;"><tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;">
<tr><td style="background:{{ brand('colors.primary') }};color:#ffffff;padding:24px 32px;font-size:20px;font-weight:bold;">{{ brand('name') }}</td></tr>
<tr><td style="padding:32px;font-size:15px;line-height:1.6;">{{ $slot }}</td></tr>
<tr><td style="padding:16px 32px;font-size:12px;color:#666;border-top:1px solid #eee;">{{ brand('name') }} · {{ url('/') }}</td></tr>
</table></td></tr></table>
</body></html>
