<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller {
  public static function ctx(string $loc, string $path, string $title, string $desc): array {
    $c = config('site');
    $u = fn ($l, $p = '') => url(trim($c['locales'][$l] . '/' . $p, '/'));
    return ['loc' => $loc, 'c' => $c, 'u' => $u, 'path' => $path, 'title' => $title, 'desc' => $desc, 'canon' => $u($loc, $path)];
  }

  public function home(string $loc) {
    $ui = config('site.ui');
    return view('pages.home', self::ctx($loc, '', $ui['title'][$loc], $ui['desc'][$loc]));
  }

  public function order(string $loc) {
    $t = config('order_ui.title')[$loc];
    return view('order', self::ctx($loc, 'order', "$t | Cleanzy", $t));
  }

  public function about(string $loc) {
    $t = config('site.ui.about_title')[$loc];
    return view('pages.about', self::ctx($loc, 'about', "$t | Cleanzy", config('site.ui.about_text')[$loc]));
  }

  public function contact(string $loc) {
    $t = config('site.ui.contact_title')[$loc];
    return view('pages.contact', self::ctx($loc, 'contact', "$t | Cleanzy", config('site.ui.desc')[$loc]));
  }

  // The language and the service come from the route itself: Laravel passes route parameters to a method
  // by position, so two parameters ({slug} + the language default) arrived in the wrong order and caused a 404.
  public function service(Request $r) {
    $loc = $r->route('loc');
    $slug = $r->route('slug');
    $s = config("site.services.$slug");
    abort_unless($s, 404);
    return view('pages.service', self::ctx($loc, "services/$slug", $s['name'][$loc] . ' | Cleanzy', $s['lead'][$loc]) + ['s' => $s, 'slug' => $slug]);
  }

  public function sitemap() {
    $c = config('site');
    $paths = ['', 'order', 'about', 'contact'];
    foreach (array_keys($c['services']) as $s) $paths[] = "services/$s";
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($c['locales'] as $prefix) foreach ($paths as $p) $xml .= '<url><loc>' . url(trim($prefix . '/' . $p, '/')) . '</loc></url>';
    return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml']);
  }
}
