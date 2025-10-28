<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WebRestaurantController;
use App\Http\Controllers\RiderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ColdDrinksAddonController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');




Route::resource('restaurants', WebRestaurantController::class);
Route::post('/restaurants/{restaurant}/toggle-status', [WebRestaurantController::class, 'toggleStatus'])->name('restaurants.toggle-status');
Route::post('/restaurants/{restaurant}/toggle-block', [WebRestaurantController::class, 'toggleBlock'])->name('restaurants.toggle-block');
Route::get('/restaurants/{restaurant}/menu', [WebRestaurantController::class, 'menu'])->name('restaurants.menu');
Route::get('/restaurants/{restaurant}/orders', [WebRestaurantController::class, 'orders'])->name('restaurants.orders');
Route::get('/orders/{order}/print', [App\Http\Controllers\Api\OrderController::class, 'printOrder'])->name('orders.print');
Route::get('/orders/{order}', [App\Http\Controllers\Api\OrderController::class, 'show'])->name('orders.show');

// Simple test route for print
Route::get('/print-test/{id}', function($id) {
    return view('orders.test-print');
})->name('print.test');
Route::get('/test-print', function() {
    return view('orders.test-print');
})->name('test.print');

// Test route for order print
Route::get('/test-order-print/{id}', function($id) {
    return view('orders.test-print');
})->name('test.order.print');

// Debug route to test print with specific order ID
Route::get('/debug-print/{id}', function($id) {
    $sampleData = [
        1 => [
            'subtotal' => 23.50,
            'delivery_fee' => 2.58,
            'total' => 27.27,
            'items' => [
                ['name' => 'Zayn\'s Classic 1001 Nights Smash Burger', 'price' => 7.25, 'quantity' => 1, 'addons' => ['Double']],
                ['name' => 'Zayn\'s Classic Garlic Smash Burger', 'price' => 7.25, 'quantity' => 1, 'addons' => ['Double']],
                ['name' => 'Zayn\'s Cajun Skin-On Fries', 'price' => 4.00, 'quantity' => 1, 'addons' => []]
            ]
        ],
        2 => [
            'subtotal' => 18.50,
            'delivery_fee' => 2.00,
            'total' => 25.70,
            'items' => [
                ['name' => 'Chicken Burger Deluxe', 'price' => 8.50, 'quantity' => 2, 'addons' => []],
                ['name' => 'French Fries Large', 'price' => 3.50, 'quantity' => 1, 'addons' => []],
                ['name' => 'Coca Cola', 'price' => 2.00, 'quantity' => 2, 'addons' => []]
            ]
        ],
        3 => [
            'subtotal' => 23.00,
            'delivery_fee' => 2.50,
            'total' => 31.10,
            'items' => [
                ['name' => 'Margherita Pizza', 'price' => 12.00, 'quantity' => 1, 'addons' => []],
                ['name' => 'Garlic Bread', 'price' => 4.50, 'quantity' => 1, 'addons' => []],
                ['name' => 'Caesar Salad', 'price' => 6.50, 'quantity' => 1, 'addons' => []]
            ]
        ]
    ];
    
    $data = $sampleData[$id] ?? $sampleData[1];
    
    return view('orders.print', [
        'order' => (object) [
            'id' => $id,
            'subtotal' => $data['subtotal'],
            'delivery_fee' => $data['delivery_fee'],
            'total' => $data['total'],
            'items' => $data['items']
        ],
        'restaurant' => (object) [
            'business_name' => 'Zayn Burgers',
            'phone' => '020 1234 5678'
        ]
    ]);
})->name('debug.print');

// Debug route to check orders
Route::get('/debug-orders', function() {
    try {
        $orders = \App\Models\Order::with(['customer', 'restaurant'])->get();
        return response()->json([
            'success' => true,
            'total_orders' => $orders->count(),
            'orders' => $orders->map(function($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer ? $order->customer->first_name . ' ' . $order->customer->last_name : 'No Customer',
                    'restaurant_name' => $order->restaurant ? $order->restaurant->business_name : 'No Restaurant',
                    'status' => $order->status,
                    'total' => $order->total
                ];
            })
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
})->name('debug.orders');

// Simple test route for print
Route::get('/simple-print/{id}', function($id) {
    return response()->json([
        'success' => true,
        'message' => 'Print route working!',
        'order_id' => $id,
        'print_url' => "/orders/{$id}/print",
        'test_url' => "/test-print"
    ]);
})->name('simple.print');

// Debug route for addon validation
Route::get('/debug-addons/{restaurant_id}', function($restaurant_id) {
    try {
        $restaurant = \App\Models\Restaurant::find($restaurant_id);
        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found'
            ]);
        }

        $addons = \App\Models\RestaurantAddon::where('restaurant_id', $restaurant_id)->get();
        
        return response()->json([
            'success' => true,
            'restaurant' => [
                'id' => $restaurant->id,
                'business_name' => $restaurant->business_name
            ],
            'addons' => $addons->map(function($addon) {
                return [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => $addon->price,
                    'is_active' => $addon->is_active,
                    'restaurant_id' => $addon->restaurant_id
                ];
            }),
            'total_addons' => $addons->count(),
            'active_addons' => $addons->where('is_active', true)->count()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
})->name('debug.addons');

Route::get('/restaurants/{restaurant}/reviews', [WebRestaurantController::class, 'reviews'])->name('restaurants.reviews')->where('restaurant', '[0-9]+');
Route::get('/restaurants/{restaurant}/analytics', [WebRestaurantController::class, 'analytics'])->name('restaurants.analytics');
Route::get('/restaurants/{restaurant}/settings', [WebRestaurantController::class, 'settings'])->name('restaurants.settings');
Route::resource('riders', RiderController::class);
Route::post('/riders/{rider}/toggle-status', [RiderController::class, 'toggleStatus'])->name('riders.toggle-status');
Route::post('/riders/{rider}/toggle-block', [RiderController::class, 'toggleBlock'])->name('riders.toggle-block');
Route::get('/riders/{rider}/services', [RiderController::class, 'services'])->name('riders.services');
Route::get('/riders/{rider}/performance', [RiderController::class, 'performance'])->name('riders.performance');
Route::get('/riders/{rider}/payment-history', [RiderController::class, 'paymentHistory'])->name('riders.payment-history');
Route::get('/riders/{rider}/assign-delivery', [RiderController::class, 'assignDelivery'])->name('riders.assign-delivery');
Route::get('/riders/{rider}/earnings', [RiderController::class, 'earnings'])->name('riders.earnings');
Route::get('/riders/{rider}/analytics', [RiderController::class, 'analytics'])->name('riders.analytics');

Route::prefix('customers')->group(function() {
    Route::get('/', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/store', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/{customer}', [CustomerController::class, 'show'])->name('customers.show'); // ✅ Add this
    Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/{customer}/services', [CustomerController::class, 'services'])->name('customers.services');
    Route::get('/{customer}/delivery-addresses', [CustomerController::class, 'deliveryAddresses'])->name('customers.delivery-addresses');
    Route::get('/{customer}/payment-methods', [CustomerController::class, 'paymentMethods'])->name('customers.payment-methods');
    Route::get('/{customer}/order-history', [CustomerController::class, 'orderHistory'])->name('customers.order-history');
});


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('certificates', CertificateController::class);
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings/certificate-types', [SettingsController::class, 'storeCertificateType'])->name('settings.certificate-types.store');
Route::put('/settings/certificate-types/{id}', [SettingsController::class, 'updateCertificateType'])->name('settings.certificate-types.update');
Route::delete('/settings/certificate-types/{id}', [SettingsController::class, 'deleteCertificateType'])->name('settings.certificate-types.delete');
Route::post('/settings/certificate-types/{id}/toggle', [SettingsController::class, 'toggleCertificateType'])->name('settings.certificate-types.toggle');
Route::post('/settings/issuing-authorities', [SettingsController::class, 'storeIssuingAuthority'])->name('settings.issuing-authorities.store');
Route::put('/settings/issuing-authorities/{id}', [SettingsController::class, 'updateIssuingAuthority'])->name('settings.issuing-authorities.update');
Route::delete('/settings/issuing-authorities/{id}', [SettingsController::class, 'deleteIssuingAuthority'])->name('settings.issuing-authorities.delete');
Route::post('/settings/issuing-authorities/{id}/toggle', [SettingsController::class, 'toggleIssuingAuthority'])->name('settings.issuing-authorities.toggle');

// Cold Drinks Addons routes
Route::post('/settings/cold-drinks-addons', [SettingsController::class, 'storeColdDrinksAddon'])->name('settings.cold-drinks-addons.store');
Route::put('/settings/cold-drinks-addons/{id}', [SettingsController::class, 'updateColdDrinksAddon'])->name('settings.cold-drinks-addons.update');
Route::delete('/settings/cold-drinks-addons/{id}', [SettingsController::class, 'deleteColdDrinksAddon'])->name('settings.cold-drinks-addons.delete');
Route::post('/settings/cold-drinks-addons/{id}/toggle', [SettingsController::class, 'toggleColdDrinksAddon'])->name('settings.cold-drinks-addons.toggle');

// Restaurant Categories routes (Menu Categories)
Route::post('/settings/categories', [SettingsController::class, 'storeCategory'])->name('settings.categories.store');
Route::put('/settings/categories/{id}', [SettingsController::class, 'updateCategory'])->name('settings.categories.update');
Route::delete('/settings/categories/{id}', [SettingsController::class, 'deleteCategory'])->name('settings.categories.destroy');
Route::post('/settings/categories/{id}/toggle', [SettingsController::class, 'toggleCategory'])->name('settings.categories.toggle');

// Second Flavor routes
Route::post('/settings/second-flavor', [SettingsController::class, 'storeSecondFlavor'])->name('settings.second-flavor.store');
Route::put('/settings/second-flavor/{id}', [SettingsController::class, 'updateSecondFlavor'])->name('settings.second-flavor.update');
Route::delete('/settings/second-flavor/{id}', [SettingsController::class, 'deleteSecondFlavor'])->name('settings.second-flavor.destroy');
Route::post('/settings/second-flavor/{id}/toggle', [SettingsController::class, 'toggleSecondFlavor'])->name('settings.second-flavor.toggle');

// Slider routes
Route::post('/settings/slider', [SettingsController::class, 'storeSlider'])->name('settings.slider.store');
Route::put('/settings/slider/{id}', [SettingsController::class, 'updateSlider'])->name('settings.slider.update');
Route::delete('/settings/slider/{id}', [SettingsController::class, 'destroySlider'])->name('settings.slider.destroy');
Route::post('/settings/slider/{id}/toggle', [SettingsController::class, 'toggleSlider'])->name('settings.slider.toggle');

// Menu routes
Route::resource('menus', MenuController::class);

// Restaurant Category routes
Route::post('/restaurant-categories', [App\Http\Controllers\RestaurantCategoryController::class, 'store'])->name('restaurant-categories.store');
Route::put('/restaurant-categories/{id}', [App\Http\Controllers\RestaurantCategoryController::class, 'update'])->name('restaurant-categories.update');
Route::delete('/restaurant-categories/{id}', [App\Http\Controllers\RestaurantCategoryController::class, 'destroy'])->name('restaurant-categories.destroy');
Route::post('/restaurant-categories/{id}/toggle', [App\Http\Controllers\RestaurantCategoryController::class, 'toggle'])->name('restaurant-categories.toggle');

// Ingredient routes
Route::post('/ingredients', [App\Http\Controllers\IngredientController::class, 'store'])->name('ingredients.store');
Route::put('/ingredients/{id}', [App\Http\Controllers\IngredientController::class, 'update'])->name('ingredients.update');
Route::delete('/ingredients/{id}', [App\Http\Controllers\IngredientController::class, 'destroy'])->name('ingredients.destroy');

// Restaurant Addon routes
Route::get('/restaurants/{restaurant}/addons', [App\Http\Controllers\RestaurantAddonController::class, 'index'])->name('restaurants.addons.index');
Route::get('/restaurants/{restaurant}/addons/create', [App\Http\Controllers\RestaurantAddonController::class, 'create'])->name('restaurants.addons.create');
Route::post('/restaurants/{restaurant}/addons', [App\Http\Controllers\RestaurantAddonController::class, 'store'])->name('restaurants.addons.store');
Route::get('/restaurants/{restaurant}/addons/{addon}/edit', [App\Http\Controllers\RestaurantAddonController::class, 'edit'])->name('restaurants.addons.edit');
Route::post('/restaurants/{restaurant}/addons/{addon}/toggle', [App\Http\Controllers\RestaurantAddonController::class, 'toggle'])->name('restaurants.addons.toggle');
Route::put('/restaurants/{restaurant}/addons/{addon}', [App\Http\Controllers\RestaurantAddonController::class, 'update'])->name('restaurants.addons.update');
Route::delete('/restaurants/{restaurant}/addons/{addon}', [App\Http\Controllers\RestaurantAddonController::class, 'destroy'])->name('restaurants.addons.destroy');
