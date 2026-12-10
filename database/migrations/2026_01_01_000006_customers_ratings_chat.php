<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('users', function (Blueprint $t) {
      $t->boolean('blocked')->default(false); $t->boolean('marketing_ok')->default(false); $t->timestamp('last_reminded_at')->nullable();
    });
    Schema::table('orders', function (Blueprint $t) {
      $t->string('cancelled_by', 10)->nullable(); $t->string('source', 20)->default('site');
    });
    Schema::create('order_ratings', function (Blueprint $t) {
      $t->id(); $t->unsignedBigInteger('order_id')->unique(); $t->unsignedTinyInteger('service_stars'); $t->text('comment')->nullable(); $t->timestamps();
    });
    Schema::create('worker_ratings', function (Blueprint $t) {
      $t->id(); $t->unsignedBigInteger('order_id')->index(); $t->unsignedBigInteger('worker_id')->index(); $t->unsignedTinyInteger('stars'); $t->timestamps();
      $t->unique(['order_id', 'worker_id']);
    });
    Schema::create('chat_messages', function (Blueprint $t) {
      $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->boolean('from_admin')->default(false); $t->text('body'); $t->timestamp('read_at')->nullable(); $t->timestamps();
    });
  }
  public function down(): void {
    Schema::dropIfExists('chat_messages'); Schema::dropIfExists('worker_ratings'); Schema::dropIfExists('order_ratings');
    Schema::table('orders', function (Blueprint $t) { $t->dropColumn(['cancelled_by', 'source']); });
    Schema::table('users', function (Blueprint $t) { $t->dropColumn(['blocked', 'marketing_ok', 'last_reminded_at']); });
  }
};
