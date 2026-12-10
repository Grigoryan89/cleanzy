<?php
namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller {
  public static function ctx(string $loc, string $path, string $title, string $desc): array {
    $c = config('site');
    $c['services'] = $c['services'] + config('extra.services', []); // adds window and floor cleaning
    $u = fn ($l, $p = '') => url(trim($c['locales'][$l] . '/' . $p, '/'));
    return ['loc' => $loc, 'c' => $c, 'u' => $u, 'path' => $path, 'title' => $title, 'desc' => $desc, 'canon' => $u($loc, $path)];
  }

  private static function safe(callable $f) { try { return $f(); } catch (\Throwable) { return collect(); } }
  private static function gallery(string $page) { return self::safe(fn () => GalleryItem::where('page', $page)->orderBy('sort')->orderByDesc('id')->get()); }

  public function home(string $loc) {
    $ui = config('site.ui');
    return view('pages.home', self::ctx($loc, '', $ui['title'][$loc], $ui['desc'][$loc]) + [
      'gallery' => self::gallery('home'), 'reviews' => self::safe(fn () => Review::where('visible', true)->latest()->limit(6)->get()),
    ]);
  }

  public function order(string $loc) {
    $reg = url(trim(config('site.locales')[$loc] . '/register', '/'));
    if (!Auth::check()) {   // an account is required to order, so the customer can rate the work afterwards
      session(['after' => url(trim(config('site.locales')[$loc] . '/order', '/'))]);
      return redirect($reg)->with('need', true);
    }
    if (Auth::user()->blocked) { Auth::logout(); return redirect($reg)->withErrors(['login' => 'blocked']); }
    $t = config('order_ui.title')[$loc];
    return view('order', self::ctx($loc, 'order', "$t | Cleanzy", $t));
  }

  public function about(string $loc) {
    $t = config('site.ui.about_title')[$loc];
    return view('pages.about', self::ctx($loc, 'about', "$t | Cleanzy", config('site.ui.about_text')[$loc]) + [
      'gallery' => self::gallery('about'), 'team' => self::safe(fn () => Worker::where('active', true)->where('show_public', true)->orderBy('name')->get()),
    ]);
  }

  public function contact(string $loc) {
    $t = config('site.ui.contact_title')[$loc];
    return view('pages.contact', self::ctx($loc, 'contact', "$t | Cleanzy", config('site.ui.desc')[$loc]));
  }

  // Language and service are read from the route (Laravel passes route parameters by position, not by name).
  public function service(Request $r) {
    $loc = $r->route('loc');
    $slug = $r->route('slug');
    $base = self::ctx($loc, "services/$slug", '', '');
    $s = $base['c']['services'][$slug] ?? null;
    abort_unless($s, 404);
    return view('pages.service', array_merge($base, ['title' => $s['name'][$loc] . ' | Cleanzy', 'desc' => $s['lead'][$loc], 's' => $s, 'slug' => $slug, 'gallery' => self::gallery($slug)]));
  }

  public function sitemap() {
    $c = config('site');
    $slugs = array_keys($c['services'] + config('extra.services', []));
    $paths = ['', 'order', 'about', 'contact'];
    foreach ($slugs as $s) $paths[] = "services/$s";
    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($c['locales'] as $prefix) foreach ($paths as $p) $xml .= '<url><loc>' . url(trim($prefix . '/' . $p, '/')) . '</loc></url>';
    return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml']);
  }
}
