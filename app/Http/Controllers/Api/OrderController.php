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
     * Show order details page (web)
     */
    public function show($orderId)
    {
        try {
            $order = Order::with(['customer', 'restaurant', 'orderItems.menu'])->find($orderId);

            if (!$order) {
                return redirect()->back()->with('error', 'Order not found');
            }

            return view('orders.show', [
                'order' => $order
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to load order details');
        }
    }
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

    /**
     * Print order receipt (Thermal Printer - 80mm)
     */
    public function printOrder($orderId)
    {
        try {
            // Try to find real order first
            $order = Order::with(['customer', 'restaurant', 'orderItems.menu'])
                ->find($orderId);

            if (!$order) {
                // Debug: Check if any orders exist
                $totalOrders = Order::count();
                \Log::info("Total orders in database: {$totalOrders}");
                \Log::info("Looking for order ID: {$orderId}");
                
                // Return error if no order found
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found',
                    'debug' => [
                        'order_id' => $orderId,
                        'total_orders' => $totalOrders
                    ]
                ], 404);
            }

            // Ensure orderItems is a collection
            if (!$order->orderItems) {
                $order->orderItems = collect([]);
            }

            // Calculate GST (assuming 20% VAT)
            $gstRate = 0.20; // 20% VAT
            $gstAmount = $order->subtotal * $gstRate;
            $serviceCharge = $order->delivery_fee ?? 2.58;
            $deliveryCharge = 1.19;
            
            // Debug: Log real order data
            \Log::info("Real order found for print:", [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'No Customer',
                'restaurant_name' => $order->restaurant ? $order->restaurant->business_name : 'No Restaurant',
                'order_items_count' => $order->orderItems->count(),
                'subtotal' => $order->subtotal,
                'total' => $order->total,
                'order_items' => $order->orderItems->map(function($item) {
                    return [
                        'menu_name' => $item->menu ? $item->menu->name : 'Unknown Item',
                        'quantity' => $item->quantity,
                        'price' => $item->total_price,
                        'addons' => $item->formatted_addons ?? []
                    ];
                })
            ]);

            // Format order data for print
            $orderData = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'subtotal' => $order->subtotal,
                'gst_amount' => $gstAmount,
                'service_charge' => $serviceCharge,
                'delivery_charge' => $deliveryCharge,
                'total' => $order->total,
                'payment_method' => $order->payment_method ?? 'Card',
                'customer_id' => $order->customer ? $order->customer->id : null,
                'customer_name' => $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'Unknown Customer',
                'customer_phone' => $order->customer ? $order->customer->phone : 'No Phone',
                'verification_code' => str_pad(rand(100000, 999999), 9, '0', STR_PAD_LEFT),
                'customer_status' => 'EXISTING CUSTOMER',
                'delivery_notes' => $order->special_instructions,
                'created_at' => $order->created_at,
                'accepted_at' => $order->created_at,
                'orderItems' => $order->orderItems->map(function($item) {
                    return (object) [
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'total_price' => $item->total_price,
                        'menu' => (object) [
                            'name' => $item->menu ? $item->menu->name : 'Unknown Item'
                        ],
                        'formatted_addons' => is_array($item->formatted_addons) ? $item->formatted_addons : []
                    ];
                })
            ];

            return view('orders.print', [
                'order' => (object) $orderData,
                'restaurant' => $order->restaurant
            ]);

        } catch (\Exception $e) {
            \Log::error('Print order failed:', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to generate print receipt',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
