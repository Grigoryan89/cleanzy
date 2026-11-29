PATCH 9
1. Copy the folders (app, database, resources, routes) over your project.
2. Run: php artisan migrate   (new table day_rules)   then   php artisan view:clear && php artisan route:clear
3. MANUAL EDIT 1 - app/Http/Controllers/OrderController.php: replace the whole method taken() with:

  private function taken(string $date): array { return \App\Support\Capacity::takenSlots($date); }

4. MANUAL EDIT 2 - resources/views/order.blade.php (the <script> part). Find:
   const P = @json($P), FROM = @json($t('from'));
   and replace with:
   const P = @json($P), FROM = @json($t('from')), TBD = @json(['hy' => 'Կճշտվի', 'ru' => 'Уточним', 'en' => 'To be confirmed'][$loc]);
   Then find:
   $('#sum').textContent = (from ? FROM + ' ' : '') + fmt(t) + ' Դ';
   and replace with:
   $('#sum').textContent = t === 0 ? TBD : (from ? FROM + ' ' : '') + fmt(t) + ' Դ';
