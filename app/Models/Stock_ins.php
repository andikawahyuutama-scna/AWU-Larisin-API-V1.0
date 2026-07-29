<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock_ins extends Model
{
    /** @use HasFactory<\Database\Factories\StockInsFactory> */
    use HasFactory;

      protected $fillable = [
        'inventory_id',
        'user_id',
        'reference_number',
        'quantity',
        'purchase_price',
        'note',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'purchase_price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventories::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
