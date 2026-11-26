<!doctype html><html lang="hy"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Cleanzy admin</title>
<style>
:root{--ink:#0b0a3d;--brand:#2a22c8;--line:#c9cdf0;--mute:#5b5d86}
body{font:15px system-ui,sans-serif;margin:0;background:#f7f8ff;color:var(--ink)}main{max-width:900px;margin:0 auto;padding:16px}
nav{background:var(--ink);padding:10px 16px;display:flex;gap:18px}nav a{color:#fff;text-decoration:none}
.o,.box{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px;margin:0 0 12px}
a.b,button{display:inline-block;border:0;background:var(--brand);color:#fff;border-radius:99px;padding:7px 15px;font:inherit;text-decoration:none;cursor:pointer}
button.g{background:#fff;color:var(--brand);border:1px solid var(--brand)}
input,select{padding:7px;border:1px solid var(--line);border-radius:8px;font:inherit;max-width:100%}code{font-size:12px;color:var(--mute);word-break:break-all}
.s-new{border-left:5px solid #e0a100}.s-price_confirmed{border-left:5px solid var(--brand)}.s-done{border-left:5px solid #1a8a3c}.s-cancelled{opacity:.55}
.row{display:flex;gap:8px;flex-wrap:wrap;align-items:center}label.w{display:inline-flex;gap:4px;align-items:center;margin-right:10px}.ok{color:#1a8a3c}
</style></head><body>
<nav><a href="{{ url('/admin') }}">Պատվերներ</a><a href="{{ url('/admin/messages') }}">Հաղորդագրություններ</a><a href="{{ url('/admin/stats') }}">Վիճակագրություն</a><a href="{{ url('/admin/workers') }}">Աշխատողներ</a><a href="{{ url('/admin/prices') }}">Գներ</a></nav>
<main>@yield('c')</main></body></html>
