<?php
namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Worker;
use App\Support\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminExtraController extends Controller {
  private const IMAGES = ['hero' => 'Գլխավոր էջ՝ մեծ նկար', 'about' => 'Մեր մասին՝ նկար', 'svc_seasonal' => 'Սեզոնային մաքրում', 'svc_renovation' => 'Հետշինարարական մաքրում',
    'svc_dry-cleaning' => 'Քիմմաքրում', 'svc_windows' => 'Վիտրաժներ և պատուհաններ', 'svc_floors' => 'Հատակի լվացում'];

  private function pages(): array {
    $p = ['home' => 'Գլխավոր էջ', 'about' => 'Մեր մասին'];
    foreach (config('site.services') + config('extra.services') as $k => $s) $p[$k] = $s['name']['hy'];
    return $p;
  }

  // ---- pictures of the site
  public function images() {
    $rows = [];
    $custom = DB::table('settings')->where('name', 'like', 'img_%')->pluck('value', 'name');
    foreach (self::IMAGES as $k => $label) $rows[] = ['key' => $k, 'label' => $label, 'url' => SiteImage::get($k), 'custom' => isset($custom["img_$k"])];
    return view('admin.images', ['rows' => $rows]);
  }

  public function saveImage(Request $r) {
    $d = $r->validate(['key' => 'required|in:' . implode(',', array_keys(self::IMAGES)), 'image' => 'required|file|mimes:jpg,jpeg,png,webp|max:6144']);
    $old = DB::table('settings')->where('name', "img_{$d['key']}")->value('value');
    $path = $r->file('image')->store('site', 'public');
    DB::table('settings')->upsert([['name' => "img_{$d['key']}", 'value' => $path]], ['name'], ['value']);
    if ($old) Storage::disk('public')->delete($old);
    return back()->with('ok', true);
  }

  public function resetImage(string $key) {
    abort_unless(isset(self::IMAGES[$key]), 404);
    $old = DB::table('settings')->where('name', "img_$key")->value('value');
    DB::table('settings')->where('name', "img_$key")->delete();
    if ($old) Storage::disk('public')->delete($old);
    return back();
  }

  // ---- gallery (photos and videos of our work, shown on the pages)
  public function gallery() { return view('admin.gallery', ['items' => GalleryItem::orderBy('page')->orderBy('sort')->orderByDesc('id')->get(), 'pages' => $this->pages()]); }

  public function addGallery(Request $r) {
    $d = $r->validate([
      'page' => 'required|in:' . implode(',', array_keys($this->pages())),
      'file' => 'required|file|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/quicktime|max:51200',
      'caption' => 'nullable|string|max:120', 'sort' => 'nullable|integer|min:0|max:999',
    ]);
    $f = $r->file('file');
    GalleryItem::create(['page' => $d['page'], 'type' => str_starts_with((string) $f->getMimeType(), 'video') ? 'video' : 'image',
      'path' => $f->store('gallery', 'public'), 'caption' => $d['caption'] ?? null, 'sort' => $d['sort'] ?? 0]);
    return back()->with('ok', true);
  }

  public function deleteGallery(GalleryItem $item) {
    Storage::disk('public')->delete($item->path);
    $item->delete();
    return back();
  }

  // ---- reviews (only the ones you add)
  public function reviews() { return view('admin.reviews', ['reviews' => Review::latest()->get()]); }

  public function addReview(Request $r) {
    Review::create($r->validate(['name' => 'required|string|max:100', 'text' => 'required|string|max:1000', 'stars' => 'required|integer|between:1,5']));
    return back();
  }

  public function deleteReview(Review $review) { $review->delete(); return back(); }

  // ---- team (workers with photo, shown on the About page when "show on site" is on)
  public function team() { return view('admin.team', ['workers' => Worker::orderByDesc('active')->orderBy('name')->get()]); }

  public function addMember(Request $r) {
    $d = $r->validate(['name' => 'required|string|max:100', 'phone' => 'nullable|string|max:32', 'role' => 'nullable|string|max:100',
      'photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096', 'show_public' => 'nullable']);
    Worker::create(['name' => $d['name'], 'phone' => $d['phone'] ?? null, 'role' => $d['role'] ?? null, 'active' => true,
      'show_public' => $r->boolean('show_public'), 'photo' => $r->file('photo')?->store('team', 'public')]);
    return back();
  }

  public function setPhoto(Request $r, Worker $worker) {
    $r->validate(['photo' => 'required|file|mimes:jpg,jpeg,png,webp|max:4096']);
    if ($worker->photo) Storage::disk('public')->delete($worker->photo);
    $worker->update(['photo' => $r->file('photo')->store('team', 'public')]);
    return back();
  }

  public function togglePublic(Worker $worker) { $worker->update(['show_public' => !$worker->show_public]); return back(); }

  // ---- visitors: people / bots, Armenia / abroad
  public function visitors() {
    $since = now()->subDays(29)->toDateString();
    $v = DB::table('visits')->where('day', '>=', $since);
    $people = (clone $v)->where('is_bot', false)->where('js_ok', true);
    $uniq = fn ($q) => (clone $q)->distinct()->count('visitor');
    return view('admin.visitors', [
      'people' => $uniq($people), 'am' => $uniq((clone $people)->where('country', 'AM')),
      'abroad' => $uniq((clone $people)->whereNotNull('country')->where('country', '!=', 'AM')), 'unknown' => $uniq((clone $people)->whereNull('country')),
      'maybe' => $uniq((clone $v)->where('is_bot', false)->where('js_ok', false)), 'botHits' => (clone $v)->where('is_bot', true)->count(),
      'countries' => (clone $people)->whereNotNull('country')->where('country', '!=', 'AM')->groupBy('country')->orderByDesc('n')->limit(10)->selectRaw('country, count(distinct visitor) as n')->get(),
      'bots' => (clone $v)->where('is_bot', true)->groupBy('bot_name')->orderByDesc('n')->limit(10)->selectRaw('bot_name, count(*) as n')->get(),
    ]);
  }
}
