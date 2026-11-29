<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('day_rules', function (Blueprint $t) {
      $t->id(); $t->date('date')->unique(); $t->unsignedSmallInteger('capacity'); $t->string('note', 100)->nullable(); $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('day_rules'); }
};
