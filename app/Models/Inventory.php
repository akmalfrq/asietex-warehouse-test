<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Inventory extends Model
{
  protected $guarded = ['id'];
  protected $casts = [
    'created_at' => 'datetime:Y-m-d H:i:s',
    'updated_at' => 'datetime:Y-m-d H:i:s'
  ];

  public function partner(): BelongsTo
  {
    return $this->belongsTo(Partner::class);
  }

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function items(): HasMany
  {
    return $this->hasMany(InventoryItem::class);
  }

  public function original(): BelongsTo
  {
    return $this->belongsTo(Inventory::class, 'inventory_id');
  }

  public function correction(): HasOne
  {
    return $this->hasOne(Inventory::class, 'inventory_id')->where('txn_type', 'c');
  }
}
