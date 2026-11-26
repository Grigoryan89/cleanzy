# Cleanzy - phase 6 (Laravel 13, PHP 8.3+)

Copy app, config, database, public, resources, routes over your cleanzy-new project, then:
  php artisan migrate      (adds contact_messages)
  php artisan config:clear && php artisan view:clear && php artisan route:clear
Admin: http://127.0.0.1:8000/admin  - username: anything, password: ADMIN_PASSWORD from .env (restart `php artisan serve` after editing .env).
Social links: add to .env  CLEANZY_FACEBOOK=https://...  CLEANZY_INSTAGRAM=https://...  CLEANZY_TIKTOK=https://...
Service photos: put jpg/webp/png named seasonal / renovation / dry-cleaning into public/images/services/ (they replace the illustrations).
Booking start times: config/cleanzy.php ('slots'). Prices: /admin/prices.

Phone numbers: only Armenian numbers are accepted (+374 77 123456, 077123456, 093-456-789; 6 digits after the operator code). Codes: config/cleanzy.php 'phone_codes'.
About page picture: put about.jpg into public/images/.
