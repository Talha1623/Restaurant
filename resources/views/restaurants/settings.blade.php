@extends('layouts.app')

@section('title', $restaurant->name . ' - Settings')
@section('content')
<div class="max-w-7xl mx-auto space-y-2 p-2">
    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-md font-bold text-gray-800 flex items-center gap-2">
                <a href="{{ route('restaurants.show', $restaurant) }}" class="hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left" style="color: #000000;"></i>
                </a>
                {{ $restaurant->name }} - Settings
            </h3>
            
            <!-- Save Button -->
            <button class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition flex items-center gap-1">
                <i class="fas fa-save"></i> Save
            </button>
        </div>
    </div>

    <!-- Settings Tabs -->
    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-4 px-3" aria-label="Tabs">
                <button class="tab-button active py-2 px-1 border-b-2 border-green-500 font-medium text-xs text-green-600" data-tab="general">
                    <i class="fas fa-cog mr-1"></i>General
                </button>
                <button class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-xs text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="menu">
                    <i class="fas fa-utensils mr-1"></i>Menu
                </button>
                <button class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-xs text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="delivery">
                    <i class="fas fa-truck mr-1"></i>Delivery
                </button>
                <button class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-xs text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="payment">
                    <i class="fas fa-credit-card mr-1"></i>Payment
                </button>
                <button class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-xs text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="notifications">
                    <i class="fas fa-bell mr-1"></i>Notify
                </button>
                <button class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-xs text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="staff">
                    <i class="fas fa-users mr-1"></i>Staff
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-3">
            <!-- General Settings Tab -->
            <div id="general-tab" class="tab-content">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    <!-- Restaurant Information -->
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Restaurant Information</h4>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Restaurant Name</label>
                            <input type="text" value="{{ $restaurant->name }}" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                            <textarea rows="2" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500" placeholder="Brief description...">Traditional British cuisine with modern twist.</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" value="{{ $restaurant->email }}" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Phone</label>
                            <input type="tel" value="{{ $restaurant->phone }}" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Address</label>
                            <textarea rows="2" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500" placeholder="Full address...">{{ $restaurant->address }}</textarea>
                        </div>
                    </div>

                    <!-- Operating Hours -->
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Operating Hours</h4>
                        
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Monday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="09:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="22:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Tuesday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="09:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="22:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Wednesday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="09:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="22:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Thursday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="09:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="22:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Friday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="09:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="23:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Saturday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="10:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="23:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-700">Sunday</span>
                                <div class="flex items-center gap-1">
                                    <input type="time" value="10:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                    <span class="text-gray-500 text-xs">to</span>
                                    <input type="time" value="21:00" class="px-1.5 py-0.5 border border-gray-300 rounded text-xs">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Settings Tab -->
            <div id="menu-tab" class="tab-content hidden">
                <div class="space-y-3">
                    <h4 class="text-sm font-semibold text-gray-800">Menu Management</h4>
                    
                    <!-- Menu Categories -->
                    <div class="bg-gray-50 p-2 rounded">
                        <h5 class="text-xs font-medium text-gray-700 mb-2">Menu Categories</h5>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <span class="text-xs">Starters</span>
                                <div class="flex gap-1">
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Delete</button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <span class="text-xs">Main Course</span>
                                <div class="flex gap-1">
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Delete</button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <span class="text-xs">Desserts</span>
                                <div class="flex gap-1">
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Delete</button>
                                </div>
                            </div>
                        </div>
                        <button class="mt-2 px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                            <i class="fas fa-plus mr-1"></i> Add Category
                        </button>
                    </div>

                    <!-- Menu Items -->
                    <div class="bg-gray-50 p-2 rounded">
                        <h5 class="text-xs font-medium text-gray-700 mb-2">Menu Items</h5>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <div>
                                    <span class="text-xs font-medium">Fish & Chips</span>
                                    <span class="text-xs text-gray-500 ml-2">£12.99</span>
                                </div>
                                <div class="flex gap-1">
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Delete</button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <div>
                                    <span class="text-xs font-medium">Chicken Tikka</span>
                                    <span class="text-xs text-gray-500 ml-2">£14.99</span>
                                </div>
                                <div class="flex gap-1">
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Delete</button>
                                </div>
                            </div>
                        </div>
                        <button class="mt-2 px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                            <i class="fas fa-plus mr-1"></i> Add Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Delivery Settings Tab -->
            <div id="delivery-tab" class="tab-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Delivery Zones</h4>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Delivery Radius (km)</label>
                            <input type="number" value="5" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Minimum Order Amount</label>
                            <input type="number" value="25" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Delivery Fee</label>
                            <input type="number" value="3.99" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Delivery Time (min)</label>
                            <input type="number" value="30" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Service Areas</h4>
                        
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between bg-gray-50 p-2 rounded">
                                <span class="text-xs">Central London</span>
                                <div class="flex items-center gap-1">
                                    <span class="text-xs text-gray-500">Free</span>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-gray-50 p-2 rounded">
                                <span class="text-xs">East London</span>
                                <div class="flex items-center gap-1">
                                    <span class="text-xs text-gray-500">£2.99</span>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-gray-50 p-2 rounded">
                                <span class="text-xs">West London</span>
                                <div class="flex items-center gap-1">
                                    <span class="text-xs text-gray-500">£3.99</span>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                        </div>
                        
                        <button class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                            <i class="fas fa-plus mr-1"></i> Add Area
                        </button>
                    </div>
                </div>
            </div>

            <!-- Payment Settings Tab -->
            <div id="payment-tab" class="tab-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Payment Methods</h4>
                        
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-credit-card text-blue-600 text-xs"></i>
                                    <span class="text-xs font-medium">Credit/Debit Card</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-mobile-alt text-green-600 text-xs"></i>
                                    <span class="text-xs font-medium">Mobile Payment</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-money-bill-wave text-yellow-600 text-xs"></i>
                                    <span class="text-xs font-medium">Cash on Delivery</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <h4 class="text-sm font-semibold text-gray-800">Tax Settings</h4>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">VAT Rate (%)</label>
                            <input type="number" value="20" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Service Charge (%)</label>
                            <input type="number" value="10" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Platform Commission (%)</label>
                            <input type="number" value="15" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-green-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Tab -->
            <div id="notifications-tab" class="tab-content hidden">
                <div class="space-y-3">
                    <h4 class="text-sm font-semibold text-gray-800">Notification Settings</h4>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                        <div class="space-y-2">
                            <h5 class="text-xs font-medium text-gray-700">Order Notifications</h5>
                            
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs">New Order Alerts</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-xs">Order Status Updates</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-xs">Cancellation Alerts</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <h5 class="text-xs font-medium text-gray-700">Customer Notifications</h5>
                            
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs">Promotional Emails</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-xs">Order Confirmations</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-xs">Delivery Updates</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Staff Management Tab -->
            <div id="staff-tab" class="tab-content hidden">
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <h4 class="text-sm font-semibold text-gray-800">Staff Management</h4>
                        <button class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                            <i class="fas fa-plus mr-1"></i> Add Staff
                        </button>
                    </div>
                    
                    <div class="bg-gray-50 p-2 rounded">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-blue-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-medium">John Smith</span>
                                        <span class="text-xs text-gray-500 block">john@restaurant.com</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="px-1.5 py-0.5 bg-green-100 text-green-800 text-xs rounded">Admin</span>
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-green-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-medium">Sarah Johnson</span>
                                        <span class="text-xs text-gray-500 block">sarah@restaurant.com</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="px-1.5 py-0.5 bg-blue-100 text-blue-800 text-xs rounded">Manager</span>
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between bg-white p-2 rounded border">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-orange-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-medium">Mike Wilson</span>
                                        <span class="text-xs text-gray-500 block">mike@restaurant.com</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="px-1.5 py-0.5 bg-orange-100 text-orange-800 text-xs rounded">Staff</span>
                                    <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">Edit</button>
                                    <button class="px-1.5 py-0.5 bg-red-500 text-white text-xs rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.getAttribute('data-tab');
            
            // Remove active class from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'border-green-500', 'text-green-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Add active class to clicked button
            button.classList.add('active', 'border-green-500', 'text-green-600');
            button.classList.remove('border-transparent', 'text-gray-500');
            
            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            
            // Show target tab content
            document.getElementById(targetTab + '-tab').classList.remove('hidden');
        });
    });
});
</script>
@endsection
