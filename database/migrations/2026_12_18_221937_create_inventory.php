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
    Schema::create('inventories', function (Blueprint $table) {
      $table->id();
      $table->string('txn_number', 13)->unique();
      $table->date('txn_date');
      $table->foreignId('inventory_id')->nullable()->cascadeOnUpdate()->cascadeOnDelete();
      $table->foreignId('partner_id')->nullable()->constrained()->cascadeOnUpdate()->cascadeOnDelete();
      $table->enum('txn_type', ['i', 'o', 'a', 'c']);
      $table->text('description')->nullable();
      $table->foreignId('user_id')->nullable();
      $table->timestamps();
    });

    Schema::create('inventory_items', function (Blueprint $table) {
      $table->id();
      $table->foreignId('inventory_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
      $table->foreignId('product_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
      $table->integer('qty');
      $table->tinyInteger('qty_sign');
      $table->decimal('cost', 14, 2)->default(0);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('inventory_items');
    Schema::dropIfExists('inventories');
  }
};
