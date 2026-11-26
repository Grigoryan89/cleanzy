<!doctype html><html lang="hy"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Cleanzy admin</title>
<style>body{font:16px system-ui,sans-serif;background:#0b0a3d;min-height:100vh;display:grid;place-items:center;margin:0}
form{background:#fff;border-radius:18px;padding:28px;width:min(360px,90vw)}h1{margin:0 0 16px;font-size:22px;color:#0b0a3d}
input{width:100%;padding:11px;border:1px solid #c9cdf0;border-radius:10px;font:inherit;box-sizing:border-box;margin-bottom:14px}
button{width:100%;background:#2a22c8;color:#fff;border:0;border-radius:99px;padding:12px;font:inherit;font-weight:700;cursor:pointer}.err{color:#b3261e;font-size:14px;margin:0 0 12px}</style></head>
<body><form method="POST" action="{{ url('/admin/login') }}">@csrf
<h1>Cleanzy · Admin</h1>
@if($errors->has('password'))<p class="err">@if(session('unset'))ADMIN_PASSWORD-ը .env ֆայլում դրված չէ (կամ դեռ «change-me» է)։@else Սխալ գաղտնաբառ։@endif</p>@endif
<input type="password" name="password" placeholder="Գաղտնաբառ" autofocus required autocomplete="current-password">
<button>Մուտք</button></form></body></html>
