<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      $table->text('name');
      $table->integer('min_stock')->default(0);
      $table->foreignId('user_id')->nullable();
      $table->timestamps();
    });

    Schema::create('product_stocks', function (Blueprint $table) {
      $table->foreignId('product_id')->primary()->constrained()->cascadeOnDelete();
      $table->integer('balance')->default(0);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('product_stocks');
    Schema::dropIfExists('products');
  }
};
