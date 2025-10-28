<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\RestaurantAddon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Add item to cart
     */
    public function addToCart(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'customer_id' => 'required|integer|exists:customers,id',
                'restaurant_id' => 'required|integer|exists:restaurants,id',
                'menu_id' => 'required|integer|exists:menus,id',
                'quantity' => 'required|integer|min:1|max:10',
                'addon_ids' => 'nullable|array',
                'addon_ids.*' => 'integer|exists:restaurant_addons,id',
                'special_instructions' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check if customer exists
            $customer = Customer::find($request->customer_id);
            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Check if restaurant exists
            $restaurant = Restaurant::find($request->restaurant_id);
            if (!$restaurant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Restaurant not found'
                ], 404);
            }

            // Check if menu exists and belongs to restaurant
            $menu = Menu::where('id', $request->menu_id)
                ->where('restaurant_id', $request->restaurant_id)
                ->where('status', 'active')
                ->first();

            if (!$menu) {
                return response()->json([
                    'success' => false,
                    'message' => 'Menu not found or not available'
                ], 404);
            }

            // Validate addons if provided
            if ($request->addon_ids && !empty($request->addon_ids)) {
                // Debug: Log addon validation details
                \Log::info('Addon validation debug:', [
                    'requested_addon_ids' => $request->addon_ids,
                    'restaurant_id' => $request->restaurant_id,
                    'addon_count_requested' => count($request->addon_ids)
                ]);

                // Check if addons exist and are active
                $validAddons = RestaurantAddon::whereIn('id', $request->addon_ids)
                    ->where('restaurant_id', $request->restaurant_id)
                    ->where('is_active', true)
                    ->get();

                \Log::info('Valid addons found:', [
                    'valid_addons_count' => $validAddons->count(),
                    'valid_addon_ids' => $validAddons->pluck('id')->toArray(),
                    'valid_addon_names' => $validAddons->pluck('name')->toArray()
                ]);

                // Check if all requested addons are valid
                if ($validAddons->count() !== count($request->addon_ids)) {
                    $invalidAddonIds = array_diff($request->addon_ids, $validAddons->pluck('id')->toArray());
                    
                    \Log::error('Invalid addons detected:', [
                        'invalid_addon_ids' => $invalidAddonIds,
                        'restaurant_id' => $request->restaurant_id
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Some addons are not available for this restaurant',
                        'debug' => [
                            'requested_addon_ids' => $request->addon_ids,
                            'valid_addon_ids' => $validAddons->pluck('id')->toArray(),
                            'invalid_addon_ids' => $invalidAddonIds,
                            'restaurant_id' => $request->restaurant_id
                        ]
                    ], 400);
                }
            }

            // Check if item already exists in cart
            $existingCartItem = Cart::where('customer_id', $request->customer_id)
                ->where('restaurant_id', $request->restaurant_id)
                ->where('menu_id', $request->menu_id)
                ->where('addon_ids', json_encode($request->addon_ids ?? []))
                ->where('special_instructions', $request->special_instructions)
                ->first();

            if ($existingCartItem) {
                // Update quantity if item already exists
                $existingCartItem->quantity += $request->quantity;
                $existingCartItem->total_price = $existingCartItem->calculateTotalPrice();
                $existingCartItem->save();

                $cartItem = $existingCartItem;
            } else {
                // Create new cart item
                $cartItem = Cart::create([
                    'customer_id' => $request->customer_id,
                    'restaurant_id' => $request->restaurant_id,
                    'menu_id' => $request->menu_id,
                    'quantity' => $request->quantity,
                    'addon_ids' => $request->addon_ids ?? [],
                    'special_instructions' => $request->special_instructions,
                    'price' => $menu->price,
                    'total_price' => 0 // Will be calculated
                ]);

                // Calculate total price
                $cartItem->total_price = $cartItem->calculateTotalPrice();
                $cartItem->save();
            }

            // Get addons for response
            $addons = collect([]);
            if ($cartItem->addon_ids && !empty($cartItem->addon_ids)) {
                $addons = RestaurantAddon::whereIn('id', $cartItem->addon_ids)
                    ->where('restaurant_id', $request->restaurant_id)
                    ->where('is_active', true)
                    ->get();
            }

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart successfully',
                'data' => [
                    'cart_item' => [
                        'id' => $cartItem->id,
                        'menu' => [
                            'id' => $menu->id,
                            'name' => $menu->name,
                            'description' => $menu->description,
                            'price' => $menu->price,
                            'currency' => $menu->currency,
                            'image_url' => $menu->image ? asset('storage/' . $menu->image) : null
                        ],
                        'quantity' => $cartItem->quantity,
                        'addons' => $addons->map(function($addon) {
                            return [
                                'id' => $addon->id,
                                'name' => $addon->name,
                                'price' => $addon->price,
                                'currency' => 'GBP'
                            ];
                        }),
                        'special_instructions' => $cartItem->special_instructions,
                        'total_price' => number_format($cartItem->total_price, 2)
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get customer's cart
     */
    public function getCart($customerId)
    {
        try {
            $customer = Customer::find($customerId);
            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            $cartItems = Cart::where('customer_id', $customerId)
                ->with(['menu', 'restaurant', 'customer'])
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cart is empty',
                    'data' => [
                        'cart' => [
                            'customer_id' => $customerId,
                            'restaurant_id' => null,
                            'restaurant_name' => null,
                            'items' => [],
                            'subtotal' => '0.00',
                            'delivery_fee' => '0.00',
                            'total' => '0.00'
                        ]
                    ]
                ]);
            }

            // Group by restaurant
            $restaurantId = $cartItems->first()->restaurant_id;
            $restaurant = Restaurant::find($restaurantId);

            $formattedItems = $cartItems->map(function($item) {
                $addons = collect([]);
                if ($item->addon_ids && !empty($item->addon_ids)) {
                    $addons = RestaurantAddon::whereIn('id', $item->addon_ids)
                        ->where('restaurant_id', $item->restaurant_id)
                        ->where('is_active', true)
                        ->get();
                }

                return [
                    'id' => $item->id,
                    'menu' => [
                        'id' => $item->menu->id,
                        'name' => $item->menu->name,
                        'description' => $item->menu->description,
                        'price' => $item->menu->price,
                        'currency' => $item->menu->currency,
                        'image_url' => $item->menu->image ? asset('storage/' . $item->menu->image) : null
                    ],
                    'quantity' => $item->quantity,
                    'addons' => $addons->map(function($addon) {
                        return [
                            'id' => $addon->id,
                            'name' => $addon->name,
                            'price' => $addon->price,
                            'currency' => 'GBP'
                        ];
                    }),
                    'special_instructions' => $item->special_instructions,
                    'total_price' => number_format($item->total_price, 2)
                ];
            });

            $subtotal = $cartItems->sum('total_price');
            $deliveryFee = 2.50; // Fixed delivery fee
            $total = $subtotal + $deliveryFee;

            return response()->json([
                'success' => true,
                'message' => 'Cart retrieved successfully',
                'data' => [
                    'cart' => [
                        'customer_id' => $customerId,
                        'restaurant_id' => $restaurantId,
                        'restaurant_name' => $restaurant->business_name,
                        'items' => $formattedItems,
                        'subtotal' => number_format($subtotal, 2),
                        'delivery_fee' => number_format($deliveryFee, 2),
                        'total' => number_format($total, 2)
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update cart item quantity
     */
    public function updateCartItem(Request $request, $cartItemId)
    {
        try {
            $validator = Validator::make($request->all(), [
                'quantity' => 'required|integer|min:1|max:10'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $cartItem = Cart::find($cartItemId);
            if (!$cartItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart item not found'
                ], 404);
            }

            $cartItem->quantity = $request->quantity;
            $cartItem->total_price = $cartItem->calculateTotalPrice();
            $cartItem->save();

            return response()->json([
                'success' => true,
                'message' => 'Cart item updated successfully',
                'data' => [
                    'cart_item' => [
                        'id' => $cartItem->id,
                        'quantity' => $cartItem->quantity,
                        'total_price' => number_format($cartItem->total_price, 2)
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update cart item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart($cartItemId)
    {
        try {
            $cartItem = Cart::find($cartItemId);
            if (!$cartItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart item not found'
                ], 404);
            }

            $cartItem->delete();

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item from cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear customer's cart
     */
    public function clearCart($customerId)
    {
        try {
            $customer = Customer::find($customerId);
            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            Cart::where('customer_id', $customerId)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
