<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStock extends Model
{
  protected $primaryKey = 'product_id';
  public $incrementing = false;
  protected $keyType = 'int';

  protected $fillable = ['product_id', 'balance'];

  protected $casts = [
    'product_id' => 'integer',
    'balance' => 'integer',
  ];

  protected $attributes = [
    'balance' => 0,
  ];

  public function product(): BelongsTo
  {
    return $this->belongsTo(Product::class, 'product_id');
  }

  public function scopeLowStock($query)
  {
    return $query->whereHas('product', function ($q) {
      $q->whereColumn('product_stocks.balance', '<=', 'products.min_stock');
    });
  }

  public function hasEnough(int $qty): bool
  {
    return $this->balance >= $qty;
  }
}
