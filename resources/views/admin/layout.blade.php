<!doctype html><html lang="hy"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Cleanzy admin</title>
<style>
:root{--ink:#0b0a3d;--brand:#2a22c8;--line:#c9cdf0;--mute:#5b5d86}
body{font:15px system-ui,sans-serif;margin:0;background:#f7f8ff;color:var(--ink)}main{max-width:1000px;margin:0 auto;padding:16px}
nav{background:var(--ink);padding:10px 16px;display:flex;gap:6px 16px;flex-wrap:wrap;align-items:center}nav a{color:#fff;text-decoration:none;font-size:14px}nav a:hover{text-decoration:underline}nav a.plus{background:var(--brand);padding:2px 12px;border-radius:99px}
.o,.box{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px;margin:0 0 12px}
a.b,button{display:inline-block;border:0;background:var(--brand);color:#fff;border-radius:99px;padding:7px 15px;font:inherit;text-decoration:none;cursor:pointer}
button.g{background:#fff;color:var(--brand);border:1px solid var(--brand)}button.d{background:#b3261e}
input,select,textarea{padding:7px;border:1px solid var(--line);border-radius:8px;font:inherit;max-width:100%}code{font-size:12px;color:var(--mute);word-break:break-all}
.s-new{border-left:8px solid #d93025;background:#fff6f5}.s-price_confirmed{border-left:5px solid var(--brand)}.s-done{border-left:5px solid #1a8a3c}.s-cancelled{opacity:.55}
.row{display:flex;gap:8px;flex-wrap:wrap;align-items:center}label.w{display:inline-flex;gap:4px;align-items:center;margin-right:10px}.ok{color:#1a8a3c}
.thumb{width:84px;height:64px;object-fit:cover;border-radius:8px;background:#e3e6ff}.ava{width:56px;height:56px;border-radius:50%;object-fit:cover;background:#e3e6ff}
.tag{display:inline-block;font-size:12px;padding:1px 8px;border-radius:99px;background:#e3e6ff;color:var(--brand)}.tag.r{background:#fde8e6;color:#b3261e}.tag.wait{background:#d93025;color:#fff;font-weight:700}
table.xl{border-collapse:collapse;width:100%;background:#fff;font-size:13px}table.xl th{background:var(--ink);color:#fff;text-align:left;padding:6px 8px;position:sticky;top:0}table.xl td{border-bottom:1px solid #e6e8f8;padding:5px 8px;vertical-align:top}table.xl tr:nth-child(even) td{background:#f7f8ff}
.scroll{overflow:auto;max-height:75vh;border:1px solid var(--line);border-radius:10px}
.alert{background:#fde8e6;border:1px solid #f3b8b3;color:#b3261e;border-radius:12px;padding:10px 14px;margin-bottom:12px}.alert a{color:#b3261e;font-weight:700}
</style></head><body>
<nav><a class="plus" href="{{ url('/admin/new-order') }}">+ Պատվեր</a><a href="{{ url('/admin') }}">Պատվերներ</a><a href="{{ url('/admin/table') }}">Աղյուսակ</a><a href="{{ url('/admin/crm') }}">CRM</a><a href="{{ url('/admin/reminders') }}">Հիշեցումներ</a><a href="{{ url('/admin/days') }}">Օրեր</a>
<a href="{{ url('/admin/customers') }}">Հաճախորդներ</a><a href="{{ url('/admin/ratings') }}">Գնահատականներ</a><a href="{{ url('/admin/messages') }}">Հաղորդագրություններ</a><a href="{{ url('/admin/visitors') }}">Այցելուներ</a><a href="{{ url('/admin/stats') }}">Վիճակագրություն</a>
<a href="{{ url('/admin/images') }}">Նկարներ</a><a href="{{ url('/admin/gallery') }}">Գալերիա</a><a href="{{ url('/admin/reviews') }}">Կարծիքներ</a><a href="{{ url('/admin/team') }}">Թիմ</a><a href="{{ url('/admin/prices') }}">Գներ</a><a href="{{ url('/admin/notify-test') }}" target="_blank">Ծանուցման թեստ</a>
<form method="POST" action="{{ url('/admin/logout') }}" style="margin-left:auto">@csrf<button class="g" style="padding:3px 12px">Դուրս գալ</button></form></nav>
<main>@yield('c')</main></body></html>
