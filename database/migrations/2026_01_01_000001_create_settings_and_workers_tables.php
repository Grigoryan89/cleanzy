<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('settings', function (Blueprint $t) { $t->string('name', 60)->primary(); $t->string('value', 100); });
    Schema::create('workers', function (Blueprint $t) {
      $t->id(); $t->string('name', 100); $t->string('phone', 32)->nullable(); $t->boolean('active')->default(true); $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('workers'); Schema::dropIfExists('settings'); }
};
