<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
        'price',
        'addon_ids',
        'special_instructions',
        'total_price'
    ];

    protected $casts = [
        'addon_ids' => 'array',
        'price' => 'decimal:2',
        'total_price' => 'decimal:2'
    ];

    /**
     * Get the order that owns the order item
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the menu that belongs to the order item
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Get addons for this order item
     */
    public function getAddonsAttribute()
    {
        if (!$this->addon_ids || empty($this->addon_ids)) {
            return collect([]);
        }

        return RestaurantAddon::whereIn('id', $this->addon_ids)
            ->where('restaurant_id', $this->order->restaurant_id)
            ->where('is_active', true)
            ->get();
    }

    /**
     * Get formatted addons string
     */
    public function getFormattedAddonsAttribute()
    {
        $addons = $this->addons;
        if ($addons->isEmpty()) {
            return 'No addons';
        }

        return $addons->pluck('name')->join(', ');
    }
}
