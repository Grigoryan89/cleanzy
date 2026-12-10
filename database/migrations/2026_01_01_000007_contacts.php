<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('contacts', function (Blueprint $t) {
      $t->id(); $t->string('phone', 20)->unique(); $t->string('name', 100)->nullable(); $t->string('address')->nullable();
      $t->string('last_service')->nullable(); $t->date('last_date')->nullable();
      $t->unsignedInteger('orders_count')->default(0); $t->unsignedBigInteger('total_spent')->default(0);
      $t->text('notes')->nullable(); $t->boolean('remind')->default(true); $t->timestamp('last_reminded_at')->nullable();
      $t->string('source', 20)->default('excel'); $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('contacts'); }
};
