<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock_out extends Model
{
    /** @use HasFactory<\Database\Factories\StockOutFactory> */
    use HasFactory;

     protected $fillable = [
        'inventory_id',
        'user_id',
        'reference_number',
        'quantity',
        'note',
    ];

    protected $casts = [
        'quantity' => 'integer',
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
