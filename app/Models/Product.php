<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    /**
     * Get all purchases for this product
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Check if product is in stock
     */
    public function inStock()
    {
        return $this->quantity > 0;
    }

    /**
     * Check if product has enough stock for a given quantity
     */
    public function hasStock($quantity)
    {
        return $this->quantity >= $quantity;
    }

    /**
     * Decrease stock after a purchase
     */
    public function decreaseStock($quantity)
    {
        $this->quantity -= $quantity;
        $this->save();
    }
}
