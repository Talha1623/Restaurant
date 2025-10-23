<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Create order from cart
     */
    public function createOrder(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'customer_id' => 'required|integer|exists:customers,id',
                'restaurant_id' => 'required|integer|exists:restaurants,id',
                'delivery_address' => 'required|array',
                'delivery_address.address_line1' => 'required|string|max:500',
                'delivery_address.city' => 'required|string|max:100',
                'delivery_address.postcode' => 'required|string|max:20',
                'payment_method' => 'required|string|in:cash,card,online',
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

            // Get customer's cart items
            $cartItems = Cart::where('customer_id', $request->customer_id)
                ->where('restaurant_id', $request->restaurant_id)
                ->with(['menu'])
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart is empty'
                ], 400);
            }

            DB::beginTransaction();

            try {
                // Create order
                $order = Order::create([
                    'customer_id' => $request->customer_id,
                    'restaurant_id' => $request->restaurant_id,
                    'order_number' => Order::generateOrderNumber(),
                    'status' => 'pending',
                    'subtotal' => $cartItems->sum('total_price'),
                    'delivery_fee' => 2.50, // Fixed delivery fee
                    'total' => $cartItems->sum('total_price') + 2.50,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'pending',
                    'delivery_address' => $request->delivery_address,
                    'special_instructions' => $request->special_instructions,
                    'estimated_delivery_time' => now()->addMinutes(30)
                ]);

                // Create order items from cart
                foreach ($cartItems as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $cartItem->menu_id,
                        'quantity' => $cartItem->quantity,
                        'price' => $cartItem->price,
                        'addon_ids' => $cartItem->addon_ids,
                        'special_instructions' => $cartItem->special_instructions,
                        'total_price' => $cartItem->total_price
                    ]);
                }

                // Clear customer's cart
                Cart::where('customer_id', $request->customer_id)
                    ->where('restaurant_id', $request->restaurant_id)
                    ->delete();

                DB::commit();

                // Load relationships for response
                $order->load(['customer', 'restaurant', 'orderItems.menu']);

                return response()->json([
                    'success' => true,
                    'message' => 'Order created successfully',
                    'data' => [
                        'order' => [
                            'id' => $order->id,
                            'order_number' => $order->order_number,
                            'customer' => [
                                'id' => $order->customer->id,
                                'name' => $order->customer->first_name . ' ' . $order->customer->last_name,
                                'phone' => $order->customer->phone,
                                'email' => $order->customer->email
                            ],
                            'restaurant' => [
                                'id' => $order->restaurant->id,
                                'name' => $order->restaurant->business_name,
                                'phone' => $order->restaurant->phone
                            ],
                            'items' => $order->orderItems->map(function($item) {
                                return [
                                    'id' => $item->id,
                                    'menu_name' => $item->menu->name,
                                    'quantity' => $item->quantity,
                                    'price' => $item->price,
                                    'addons' => $item->formatted_addons,
                                    'special_instructions' => $item->special_instructions,
                                    'total_price' => $item->total_price
                                ];
                            }),
                            'subtotal' => $order->subtotal,
                            'delivery_fee' => $order->delivery_fee,
                            'total' => $order->total,
                            'status' => $order->status,
                            'payment_method' => $order->payment_method,
                            'payment_status' => $order->payment_status,
                            'delivery_address' => $order->formatted_address,
                            'special_instructions' => $order->special_instructions,
                            'estimated_delivery_time' => $order->estimated_delivery_time,
                            'created_at' => $order->created_at
                        ]
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get restaurant orders
     */
    public function getRestaurantOrders($restaurantId)
    {
        try {
            $restaurant = Restaurant::find($restaurantId);
            if (!$restaurant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Restaurant not found'
                ], 404);
            }

            $orders = Order::where('restaurant_id', $restaurantId)
                ->with(['customer', 'orderItems.menu'])
                ->orderBy('created_at', 'desc')
                ->get();

            $formattedOrders = $orders->map(function($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer' => [
                        'name' => $order->customer->first_name . ' ' . $order->customer->last_name,
                        'phone' => $order->customer->phone,
                        'email' => $order->customer->email
                    ],
                    'items' => $order->orderItems->map(function($item) {
                        return [
                            'menu_name' => $item->menu->name,
                            'quantity' => $item->quantity,
                            'addons' => $item->formatted_addons,
                            'price' => $item->total_price
                        ];
                    }),
                    'total' => $order->total,
                    'status' => $order->status,
                    'status_class' => $order->status_badge_class,
                    'payment_status' => $order->payment_status,
                    'delivery_address' => $order->formatted_address,
                    'special_instructions' => $order->special_instructions,
                    'created_at' => $order->created_at,
                    'time_ago' => $order->created_at->diffForHumans()
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Restaurant orders retrieved successfully',
                'data' => [
                    'orders' => $formattedOrders,
                    'total_count' => $formattedOrders->count()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve restaurant orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, $orderId)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|string|in:pending,confirmed,preparing,ready,delivered,cancelled'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $order = Order::find($orderId);
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $order->status = $request->status;
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'data' => [
                    'order' => [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'status' => $order->status,
                        'status_class' => $order->status_badge_class
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
