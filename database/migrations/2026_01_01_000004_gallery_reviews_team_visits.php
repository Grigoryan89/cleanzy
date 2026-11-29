<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('gallery_items', function (Blueprint $t) {
      $t->id(); $t->string('page', 40)->index(); $t->string('type', 5); $t->string('path'); $t->string('caption')->nullable();
      $t->integer('sort')->default(0); $t->timestamps();
    });
    Schema::create('reviews', function (Blueprint $t) {
      $t->id(); $t->string('name', 100); $t->text('text'); $t->unsignedTinyInteger('stars')->default(5); $t->boolean('visible')->default(true); $t->timestamps();
    });
    Schema::table('workers', function (Blueprint $t) {
      $t->string('photo')->nullable(); $t->string('role', 100)->nullable(); $t->boolean('show_public')->default(false);
    });
    Schema::table('visits', function (Blueprint $t) {
      $t->boolean('is_bot')->default(false); $t->string('bot_name', 40)->nullable(); $t->string('country', 2)->nullable(); $t->boolean('js_ok')->default(false);
    });
  }
  public function down(): void {
    Schema::dropIfExists('reviews'); Schema::dropIfExists('gallery_items');
    Schema::table('workers', function (Blueprint $t) { $t->dropColumn(['photo', 'role', 'show_public']); });
    Schema::table('visits', function (Blueprint $t) { $t->dropColumn(['is_bot', 'bot_name', 'country', 'js_ok']); });
  }
};
