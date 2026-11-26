<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('orders', function (Blueprint $t) {
      $t->id();
      $t->string('token', 40)->unique();      // secret link for the customer's status page
      $t->string('service', 20);              // seasonal | renovation | dry
      $t->json('details')->nullable();        // mode, area, workers, parts, items, extras
      $t->json('media')->nullable();          // uploaded photos / videos
      $t->date('date');
      $t->string('time', 5);
      $t->string('name');
      $t->string('phone', 32);
      $t->string('address');
      $t->text('notes')->nullable();
      $t->unsignedInteger('estimate');
      $t->boolean('estimate_from')->default(false);
      $t->unsignedInteger('final_price')->nullable();
      $t->string('status', 20)->default('new'); // new | price_confirmed | done | cancelled
      $t->json('workers')->nullable();
      $t->string('lang', 2)->default('hy');
      $t->timestamps();
      $t->index(['date', 'time']);
    });
  }
  public function down(): void { Schema::dropIfExists('orders'); }
};
