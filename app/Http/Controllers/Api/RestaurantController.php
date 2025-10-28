<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RestaurantController extends Controller
{
    /**
     * Get all restaurants
     */
    public function index(Request $request)
    {
        $query = Restaurant::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('legal_name', 'like', "%{$search}%")
                  ->orWhere('business_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by city
        if ($request->has('city')) {
            $query->where('city', 'like', "%{$request->get('city')}%");
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $restaurants = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $restaurants
        ]);
    }

    /**
     * Create a new restaurant
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'legal_name' => 'required|string|max:255',
            'business_name' => 'required|string|max:255',
            'address_line1' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postcode' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:restaurants,email',
            'password' => 'required|string|min:6',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i',
            'min_order' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'cuisine_tags' => 'nullable|string|max:255',
            'delivery_zone' => 'nullable|string|max:50',
            'delivery_postcode' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $firstError = $errors->first();
            
            return response()->json([
                'success' => false,
                'message' => $firstError
            ], 200);
        }

        $data = $request->all();
        
        // Handle file uploads
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('restaurant-logos', 'public');
        }
        
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('restaurant-banners', 'public');
        }

        // Hash password
        $data['restaurant_password'] = Hash::make($data['password']);
        unset($data['password']);

        $restaurant = Restaurant::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Restaurant created successfully',
            'data' => [
                'restaurant' => $this->formatRestaurant($restaurant)
            ]
        ], 201);
    }

    /**
     * Get all restaurants with complete details (menus, certificates, etc.)
     */
    public function getAllRestaurantsCompleteDetails(Request $request)
    {
        try {
            // Get all restaurants (active and non-blocked by default)
            $query = Restaurant::where('status', 'active')
                ->where('blocked', false);

            // Optional: Show all restaurants including inactive/blocked (for admin)
            if ($request->has('show_all') && $request->get('show_all') == true) {
                $query = Restaurant::query();
            }

            // Search functionality
            if ($request->has('search')) {
                $search = $request->get('search');
                $query->where(function($q) use ($search) {
                    $q->where('business_name', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%")
                      ->orWhere('cuisine_tags', 'like', "%{$search}%");
                });
            }

            // Filter by city
            if ($request->has('city')) {
                $query->where('city', 'like', "%{$request->get('city')}%");
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->get('status'));
            }

            $restaurants = $query->orderBy('business_name')->get();

            $restaurantsWithDetails = $restaurants->map(function($restaurant) {
                // Get menus for this restaurant
                $menus = \App\Models\Menu::where('restaurant_id', $restaurant->id)
                    ->where('status', 'active')
                    ->with(['images' => function($query) {
                        $query->where('is_primary', true)->orderBy('sort_order');
                    }])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($menu) {
                        // Get the primary image URL from MenuImage relationship first
                        $imageUrl = null;
                        if ($menu->images && $menu->images->count() > 0) {
                            $primaryImage = $menu->images->first();
                            if ($primaryImage && $primaryImage->image_url) {
                                $imageUrl = asset('storage/' . ltrim($primaryImage->image_url, '/'));
                            }
                        }
                        
                        // Fallback to the old image column if no MenuImage exists
                        if (!$imageUrl && $menu->image) {
                            $imageUrl = asset('storage/' . ltrim($menu->image, '/'));
                        }
                        
                        return [
                            'id' => $menu->id,
                            'name' => $menu->name,
                            'description' => $menu->description,
                            'price' => $menu->price,
                            'vat_price' => $menu->vat_price,
                            'currency' => $menu->currency,
                            'status' => $menu->status,
                            'is_available' => $menu->is_available,
                            'image_url' => $imageUrl,
                            'created_at' => $menu->created_at
                        ];
                    });

                // Get certificates for this restaurant
                $certificates = [];
                try {
                    $certificates = \App\Models\Certificate::where('restaurant_id', $restaurant->id)
                        ->where('status', 'active')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function($certificate) {
                            return [
                                'id' => $certificate->id,
                                'name' => $certificate->name,
                                'type' => $certificate->type,
                                'issue_date' => $certificate->issue_date,
                                'expiry_date' => $certificate->expiry_date,
                                'issuing_authority' => $certificate->issuing_authority,
                                'certificate_file_url' => $certificate->certificate_file && is_string($certificate->certificate_file)
                                    ? asset('storage/' . ltrim($certificate->certificate_file, '/'))
                                    : null,
                                'created_at' => $certificate->created_at
                            ];
                        });
                } catch (\Exception $e) {
                    \Log::error('Certificates query failed for restaurant ' . $restaurant->id . ': ' . $e->getMessage());
                    $certificates = collect([]);
                }

                return [
                    'restaurant' => $this->formatRestaurant($restaurant),
                    'menus' => $menus,
                    'certificates' => $certificates
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'All restaurants with complete details retrieved successfully',
                'data' => [
                    'restaurants' => $restaurantsWithDetails,
                    'total_count' => $restaurantsWithDetails->count()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve restaurants with complete details',
                'error' => $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            ], 500);
        }
    }

    /**
     * Simple test method
     */
    public function getCompleteDetails(Request $request)
    {
        try {
            // Validate the incoming request to ensure 'restaurant_id' is present
            $validator = Validator::make($request->all(), [
                'restaurant_id' => 'required|integer'
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors();
                $firstError = $errors->first();
                
                return response()->json([
                    'success' => false,
                    'message' => $firstError
                ], 200);
            }

            // Retrieve the restaurant ID from the request body
            $restaurantId = $request->input('restaurant_id');
            $restaurant = Restaurant::find($restaurantId);

            if (!$restaurant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Restaurant not found',
                    'error' => "Restaurant with ID {$restaurantId} does not exist in the database"
                ], 200);
            }

            // STEP 3: Add menus + certificates (with debug)
            $menus = \App\Models\Menu::where('restaurant_id', $restaurantId)
                ->where('status', 'active')
                ->with(['category'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($menu) use ($restaurantId) {
                    $menuData = [
                        'id' => $menu->id,
                        'restaurant_id' => $menu->restaurant_id,
                        'name' => $menu->name,
                        'category_id' => $menu->category_id,
                        'description' => $menu->description,
                        'price' => $menu->price,
                        'vat_price' => $menu->vat_price,
                        'currency' => $menu->currency ?? 'GBP',
                        'status' => $menu->status == 'active' ? 1 : 0,
                        'is_available' => $menu->is_available ? 1 : 0,
                        'spice_level' => $menu->spice_level ?? 0,
                        'preparation_time' => $menu->preparation_time,
                        'calories' => $menu->calories,
                        'tags' => is_string($menu->tags) ? $menu->tags : implode(', ', $menu->tags ?? []),
                        'ingredients' => $menu->ingredients,
                        'allergen' => $menu->allergen,
                        'dietary_flags' => is_string($menu->dietary_flags) ? $menu->dietary_flags : implode(', ', $menu->dietary_flags ?? []),
                        'image' => $menu->image,
                        'created_at' => $menu->created_at
                    ];
                    
                    // Add category information
                    if ($menu->category) {
                        $menuData['category'] = [
                            'id' => $menu->category->id,
                            'name' => $menu->category->name,
                            'image' => $menu->category->image ? asset('storage/' . $menu->category->image) : null
                        ];
                    }
                    
                    // Get all restaurant addons (not menu-specific)
                    $restaurantAddons = \App\Models\RestaurantAddon::where('restaurant_id', $restaurantId)
                        ->where('is_active', true)
                        ->get()
                        ->map(function($addon) {
                            return [
                                'id' => $addon->id,
                                'name' => $addon->name,
                                'price' => $addon->price,
                                'currency' => 'GBP',
                                'description' => $addon->description ?? '',
                                'image' => $addon->image ? asset('storage/' . $addon->image) : null,
                                'is_available' => $addon->is_active ? 1 : 0
                            ];
                        })->values()->toArray();
                    
                    $menuData['addons'] = $restaurantAddons;
                    
                    return $menuData;
                });

            // Get certificates for the restaurant
            $certificates = [];
            try {
                $certificates = \App\Models\Certificate::where('restaurant_id', $restaurantId)
                    ->where('status', 'active')
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($certificate) {
                        return [
                            'id' => $certificate->id,
                            'name' => $certificate->name,
                            'type' => $certificate->type,
                            'issue_date' => $certificate->issue_date,
                            'expiry_date' => $certificate->expiry_date,
                            'issuing_authority' => $certificate->issuing_authority,
                            'certificate_file_url' => $certificate->certificate_file && is_string($certificate->certificate_file)
                                ? asset('storage/' . ltrim($certificate->certificate_file, '/'))
                                : null,
                            'created_at' => $certificate->created_at
                        ];
                    });
            } catch (\Exception $e) {
                $certificates = collect([]);
            }

            // Get all menu categories for the restaurant
            $categories = [];
            try {
                $categories = \App\Models\MenuCategory::where('restaurant_id', $restaurantId)
                    ->orderBy('name')
                    ->get()
                    ->map(function($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                            'image' => $category->image ? asset('storage/' . $category->image) : null,
                            'created_at' => $category->created_at
                        ];
                    });
            } catch (\Exception $e) {
                $categories = collect([]);
            }

            // Get all second flavors (global - not restaurant specific)
            $flavors = [];
            try {
                $flavors = \App\Models\SecondFlavor::orderBy('name')
                    ->get()
                    ->map(function($flavor) {
                        return [
                            'id' => $flavor->id,
                            'name' => $flavor->name,
                            'image' => $flavor->image ? asset('storage/' . $flavor->image) : null,
                            'created_at' => $flavor->created_at
                        ];
                    });
            } catch (\Exception $e) {
                $flavors = collect([]);
            }

            // Get all addons for the restaurant
            $addons = [];
            try {
                $addons = \App\Models\RestaurantAddon::where('restaurant_id', $restaurantId)
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->get()
                    ->map(function($addon) {
                        return [
                            'id' => $addon->id,
                            'name' => $addon->name,
                            'price' => $addon->price,
                            'description' => $addon->description,
                            'image' => $addon->image ? asset('storage/' . $addon->image) : null,
                            'is_active' => $addon->is_active ? 1 : 0,
                            'created_at' => $addon->created_at
                        ];
                    });
            } catch (\Exception $e) {
                $addons = collect([]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Restaurant details retrieved successfully',
                'data' => [
                    'restaurant' => $this->formatRestaurant($restaurant),
                    'menus' => $menus,
                    'certificates' => $certificates,
                    'categories' => $categories,
                    'flavors' => $flavors,
                    'addons' => $addons
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve restaurant details',
                'error' => $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            ], 500);
        }
    }

    /**
     * Get a specific restaurant with ID in request body
     */
    public function showWithIdInBody(Request $request)
    {
        try {
            // Validate the incoming request to ensure 'id' is present
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Retrieve the restaurant ID from the request body
            $restaurantId = $request->input('id');
            $restaurant = Restaurant::find($restaurantId);

            if (!$restaurant) {
                // Debug: Log all available restaurant IDs
                $allRestaurantIds = Restaurant::pluck('id')->toArray();
                $totalRestaurants = Restaurant::count();
                $latestRestaurant = Restaurant::latest()->first();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Restaurant not found',
                    'error' => "Restaurant with ID {$restaurantId} does not exist in the database",
                    'debug' => [
                        'requested_id' => $restaurantId,
                        'available_ids' => $allRestaurantIds,
                        'total_restaurants' => $totalRestaurants,
                        'latest_restaurant_id' => $latestRestaurant ? $latestRestaurant->id : 'none',
                        'latest_restaurant_name' => $latestRestaurant ? $latestRestaurant->business_name : 'none'
                    ]
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Restaurant retrieved successfully',
                'data' => [
                    'restaurant' => $this->formatRestaurant($restaurant)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve restaurant',
                'error' => $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]
            ], 500);
        }
    }

    /**
     * Get a specific restaurant
     */
    public function show($id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'restaurant' => $this->formatRestaurant($restaurant)
            ]
        ]);
    }

    /**
     * Update a restaurant
     */
    public function update(Request $request, $id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'legal_name' => 'sometimes|required|string|max:255',
            'business_name' => 'sometimes|required|string|max:255',
            'address_line1' => 'sometimes|required|string|max:500',
            'city' => 'sometimes|required|string|max:100',
            'postcode' => 'sometimes|required|string|max:20',
            'phone' => 'sometimes|required|string|max:20',
            'contact_person' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:restaurants,email,' . $id,
            'password' => 'sometimes|string|min:6',
            'opening_time' => 'sometimes|required|date_format:H:i',
            'closing_time' => 'sometimes|required|date_format:H:i',
            'min_order' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|required|in:active,inactive',
            'cuisine_tags' => 'nullable|string|max:255',
            'delivery_zone' => 'nullable|string|max:50',
            'delivery_postcode' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $firstError = $errors->first();
            
            return response()->json([
                'success' => false,
                'message' => $firstError
            ], 200);
        }

        $data = $request->all();

        // Handle file uploads
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($restaurant->logo) {
                Storage::disk('public')->delete($restaurant->logo);
            }
            $data['logo'] = $request->file('logo')->store('restaurant-logos', 'public');
        }
        
        if ($request->hasFile('banner')) {
            // Delete old banner
            if ($restaurant->banner) {
                Storage::disk('public')->delete($restaurant->banner);
            }
            $data['banner'] = $request->file('banner')->store('restaurant-banners', 'public');
        }

        // Hash password if provided
        if (isset($data['password'])) {
            $data['restaurant_password'] = Hash::make($data['password']);
            unset($data['password']);
        }

        $restaurant->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Restaurant updated successfully',
            'data' => [
                'restaurant' => $this->formatRestaurant($restaurant->fresh())
            ]
        ]);
    }

    /**
     * Delete a restaurant
     */
    public function destroy($id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found'
            ], 404);
        }

        // Delete associated files
        if ($restaurant->logo) {
            Storage::disk('public')->delete($restaurant->logo);
        }
        if ($restaurant->banner) {
            Storage::disk('public')->delete($restaurant->banner);
        }

        $restaurant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restaurant deleted successfully'
        ]);
    }

    /**
     * Toggle restaurant status
     */
    public function toggleStatus($id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found'
            ], 404);
        }

        $restaurant->status = $restaurant->status === 'active' ? 'inactive' : 'active';
        $restaurant->save();

        return response()->json([
            'success' => true,
            'message' => 'Restaurant status updated successfully',
            'data' => [
                'restaurant' => $this->formatRestaurant($restaurant)
            ]
        ]);
    }

    /**
     * Toggle restaurant blocked status
     */
    public function toggleBlock($id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found'
            ], 404);
        }

        $restaurant->blocked = !$restaurant->blocked;
        $restaurant->save();

        return response()->json([
            'success' => true,
            'message' => 'Restaurant block status updated successfully',
            'data' => [
                'restaurant' => $this->formatRestaurant($restaurant)
            ]
        ]);
    }

    /**
     * Format restaurant data for API response
     */
    private function formatRestaurant($restaurant)
    {
        return [
            'id' => $restaurant->id,
            'legal_name' => $restaurant->legal_name,
            'business_name' => $restaurant->business_name,
            'address_line1' => $restaurant->address_line1,
            'city' => $restaurant->city,
            'postcode' => $restaurant->postcode,
            'phone' => $restaurant->phone,
            'contact_person' => $restaurant->contact_person,
            'email' => $restaurant->email,
            'opening_time' => $restaurant->opening_time,
            'closing_time' => $restaurant->closing_time,
            'min_order' => $restaurant->min_order,
            'status' => $restaurant->status,
            'blocked' => $restaurant->blocked,
            'cuisine_tags' => $restaurant->cuisine_tags,
            'delivery_zone' => $restaurant->delivery_zone,
            'delivery_postcode' => $restaurant->delivery_postcode,
            'logo' => $restaurant->logo ? asset('storage/' . $restaurant->logo) : null,
            'banner' => $restaurant->banner ? asset('storage/' . $restaurant->banner) : null,
            'created_at' => $restaurant->created_at,
            'updated_at' => $restaurant->updated_at,
        ];
    }
}
