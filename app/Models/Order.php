<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
  protected $guarded = [];
  protected $casts = ['details' => 'array', 'media' => 'array', 'workers' => 'array', 'date' => 'date', 'estimate_from' => 'boolean'];

  const SERVICES = ['seasonal' => 'Սեզոնային', 'renovation' => 'Հետշինարարական', 'dry' => 'Քիմմաքրում', 'windows' => 'Վիտրաժներ/պատուհաններ', 'floors' => 'Հատակի լվացում', 'other' => 'Այլ'];
  const SOURCES = ['site' => 'կայք', 'phone' => 'զանգ', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'whatsapp' => 'WhatsApp', 'other' => 'այլ'];
  const LABELS = ['windows' => 'պատուհաններ', 'bathrooms' => 'սանհանգույց', 'sofa' => 'բազմոց + 2 բազկաթոռ', 'sofa_pillows' => 'բազմոց + 2 բազկաթոռ + բարձեր',
    'mattress' => 'ներքնակ', 'fridge' => 'սառնարանի ներսը', 'oven' => 'ջեռոցի ներսը', 'balcony' => 'պատշգամբ'];

  /** Human-readable (Armenian) description of what was ordered. */
  public function summary(): string {
    $d = $this->details ?? [];
    $p = [self::SERVICES[$this->service] ?? $this->service];
    if (!empty($d['area'])) $p[] = $d['area'] . ' մ², ' . ($d['workers'] ?? 1) . ' աշխատակից';
    if (($d['mode'] ?? '') === 'partial') $p[] = 'մասնակի';
    foreach (($d['parts'] ?? []) + ($d['items'] ?? []) as $k => $v) if ($v) $p[] = (self::LABELS[$k] ?? $k) . ' × ' . $v;
    foreach ($d['extras'] ?? [] as $e) $p[] = '+ ' . (self::LABELS[$e] ?? $e);
    if (!empty($d['other'])) $p[] = $d['other'];
    return implode(', ', $p);
  }

  /** Message for the workers: no price on purpose. */
  public function workerText(): string {
    return "📅 {$this->date->format('d.m.Y')} {$this->time}\n📍 {$this->address}\n👤 {$this->name} {$this->phone}\n🧽 {$this->summary()}" . ($this->notes ? "\n📝 {$this->notes}" : '');
  }
}
