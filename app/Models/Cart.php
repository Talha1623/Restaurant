<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'restaurant_id', 
        'menu_id',
        'quantity',
        'addon_ids',
        'special_instructions',
        'price',
        'total_price'
    ];

    protected $casts = [
        'addon_ids' => 'array',
        'price' => 'decimal:2',
        'total_price' => 'decimal:2'
    ];

    /**
     * Get the customer that owns the cart item
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the restaurant that owns the cart item
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Get the menu that belongs to the cart item
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Get addons for this cart item
     */
    public function getAddonsAttribute()
    {
        if (!$this->addon_ids || empty($this->addon_ids)) {
            return collect([]);
        }

        return RestaurantAddon::whereIn('id', $this->addon_ids)
            ->where('restaurant_id', $this->restaurant_id)
            ->where('is_active', true)
            ->get();
    }

    /**
     * Calculate total price including addons
     */
    public function calculateTotalPrice()
    {
        $menuPrice = $this->price * $this->quantity;
        $addonPrice = 0;

        if ($this->addon_ids && !empty($this->addon_ids)) {
            $addons = RestaurantAddon::whereIn('id', $this->addon_ids)
                ->where('restaurant_id', $this->restaurant_id)
                ->where('is_active', true)
                ->get();
            
            $addonPrice = $addons->sum('price') * $this->quantity;
        }

        return $menuPrice + $addonPrice;
    }
}
