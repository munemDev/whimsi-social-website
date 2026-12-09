<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Admin') · {{ brand('name') }}</title>
<link rel="icon" href="{{ asset('assets/brand/favicon.svg') }}" type="image/svg+xml">
<style>
:root{--blue:#1D4ED8;--navy:#0B2265;--yel:#FFD000;--ink:#14131A;--line:#E3E5EC;--bg:#F5F6FA;--muted:#6B7080;--r:8px}
*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:var(--ink);background:var(--bg)}
a{color:var(--blue)}.bar{background:var(--blue);color:#fff}.bar .in{display:flex;align-items:center;gap:20px;max-width:1240px;margin:auto;padding:12px 24px}
.bar img{height:40px;display:block}.bar nav{margin-left:auto;display:flex;gap:16px;align-items:center}.bar a{color:#fff;text-decoration:none;font-weight:600}
main{max-width:1240px;margin:auto;padding:28px 24px 60px}h1{font-size:26px;margin:0 0 18px}
.card{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:20px}
.btn{display:inline-flex;align-items:center;gap:6px;border:2px solid var(--ink);background:var(--yel);color:var(--ink);font-weight:700;padding:8px 14px;border-radius:var(--r);cursor:pointer;text-decoration:none;font-size:14px;box-shadow:3px 3px 0 var(--ink)}
.btn--ghost{background:#fff}.btn--danger{background:#fff;color:#B42318;border-color:#B42318;box-shadow:none}.btn--link{background:none;border:0;box-shadow:none;color:#fff;padding:0;font-weight:600}
input,select,textarea{font:inherit;padding:9px 12px;border:1px solid #C9CDD8;border-radius:var(--r);background:#fff;width:100%}
label{font-weight:600;font-size:13px;display:block;margin-bottom:6px}
.tools{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}.tools input{max-width:320px}.tools select{max-width:180px}
.chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}.chip{padding:5px 12px;border:1px solid var(--line);border-radius:var(--r);background:#fff;text-decoration:none;color:var(--ink);font-size:13px}.chip.on{background:var(--navy);color:#fff;border-color:var(--navy)}
table{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:var(--r);overflow:hidden}th,td{text-align:left;padding:11px 14px;border-bottom:1px solid var(--line);vertical-align:top}th{background:#FAFBFD;font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:var(--muted)}
tr.unread td{font-weight:700}tr:hover td{background:#FAFBFF}.muted{color:var(--muted);font-size:13px}
.badge{display:inline-block;padding:2px 9px;border-radius:6px;font-size:12px;font-weight:700;background:#EEF2FF;color:var(--blue)}.badge--new{background:var(--yel);color:var(--ink)}.badge--won{background:#DCFCE7;color:#166534}.badge--lost,.badge--spam{background:#F3F4F6;color:#6B7280}
.flash{background:#DCFCE7;border:1px solid #86EFAC;padding:10px 14px;border-radius:var(--r);margin-bottom:16px}.err{color:#B42318;font-size:13px;margin-top:4px}
dl{display:grid;grid-template-columns:160px 1fr;gap:10px 16px;margin:0}dt{color:var(--muted)}dd{margin:0;word-break:break-word}
.grid{display:grid;grid-template-columns:1.6fr 1fr;gap:20px}@media(max-width:860px){.grid{grid-template-columns:1fr}dl{grid-template-columns:1fr}table{display:block;overflow-x:auto}}
.pager{margin-top:16px}.pager nav{display:flex;gap:6px;flex-wrap:wrap}.pager svg{width:16px}
</style>
</head>
<body>
<header class="bar"><div class="in">
    <a href="{{ route('admin.inquiries.index') }}"><img src="{{ asset('assets/brand/logo-primary.svg') }}" alt="{{ brand('name') }} admin"></a>
    @auth
    <nav>
        <a href="{{ route('admin.inquiries.index') }}">Inquiries</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">View site ↗</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn--link">Log out</button></form>
    </nav>
    @endauth
</div></header>
<main>
    @if (session('admin_status'))<div class="flash" role="status">{{ session('admin_status') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
