<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventories extends Model
{
    /** @use HasFactory<\Database\Factories\InventoriesFactory> */
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'inventory_code',
        'category_id',
        'supplier_id',
        'barcode',
        'name',
        'description',
        'purchase_price',
        'selling_price',
        'stock',
        'minimum_stock',
        'unit',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock' => 'integer',
        'minimum_stock' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function stockIns()
    {
        return $this->hasMany(Stock_ins::class);
    }

    public function stockOuts()
    {
        return $this->hasMany(Stock_out::class);
    }

    public function orderItems()
    {
        return $this->hasMany(Order_items::class);
    }
}
