<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('users', function (Blueprint $t) {
      $t->string('phone', 32)->nullable()->unique();
      $t->string('email')->nullable()->change(); // customers sign up with a phone number, email is optional
    });
    Schema::table('orders', function (Blueprint $t) { $t->unsignedBigInteger('user_id')->nullable()->index(); });
    Schema::create('visits', function (Blueprint $t) {
      $t->id(); $t->date('day'); $t->string('visitor', 32); $t->unsignedBigInteger('user_id')->nullable();
      $t->string('path', 120); $t->string('loc', 2); $t->timestamp('created_at')->nullable();
      $t->index(['day', 'visitor']);
    });
  }
  public function down(): void {
    Schema::dropIfExists('visits');
    Schema::table('orders', function (Blueprint $t) { $t->dropColumn('user_id'); });
    Schema::table('users', function (Blueprint $t) { $t->dropColumn('phone'); });
  }
};
