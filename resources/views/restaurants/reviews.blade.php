@extends('layouts.app')

@section('title', $restaurant->name . ' - Reviews')
@section('content')
<div class="max-w-7xl mx-auto space-y-2 p-2">
    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-md font-bold text-gray-800 flex items-center gap-2">
                <a href="{{ route('restaurants.show', $restaurant) }}" class="hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left" style="color: #000000;"></i>
                </a>
                {{ $restaurant->name }} - Reviews
            </h3>
            
            <!-- Quick Actions -->
            <button class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition flex items-center gap-1">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Reviews Statistics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2">
        <!-- Total Reviews -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Total Reviews</p>
                    <p class="text-xl font-bold text-gray-800">{{ $totalReviews ?? 0 }}</p>
                </div>
                <div class="p-1.5 bg-blue-100 rounded">
                    <i class="fas fa-comments text-blue-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Average Rating -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Avg Rating</p>
                    <p class="text-xl font-bold text-gray-800">{{ number_format($averageRating ?? 0, 1) }}</p>
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($averageRating ?? 0))
                                <i class="fas fa-star text-yellow-400 text-xs"></i>
                            @else
                                <i class="far fa-star text-gray-300 text-xs"></i>
                            @endif
                        @endfor
                    </div>
                </div>
                <div class="p-1.5 bg-yellow-100 rounded">
                    <i class="fas fa-star text-yellow-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Recent Reviews -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">This Month</p>
                    <p class="text-xl font-bold text-gray-800">{{ $thisMonthReviews ?? 0 }}</p>
                </div>
                <div class="p-1.5 bg-green-100 rounded">
                    <i class="fas fa-calendar-alt text-green-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- 5 Star Reviews -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">5 Star</p>
                    <p class="text-xl font-bold text-gray-800">{{ $ratingDistribution[5] ?? 0 }}</p>
                </div>
                <div class="p-1.5 bg-yellow-100 rounded">
                    <i class="fas fa-star text-yellow-600 text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating Distribution -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <h3 class="text-sm font-semibold text-gray-800 mb-2">Rating Distribution</h3>
        <div class="space-y-1.5">
            @for($rating = 5; $rating >= 1; $rating--)
                @php
                    $count = $ratingDistribution[$rating] ?? 0;
                    $percentage = $totalReviews > 0 ? round(($count / $totalReviews) * 100, 1) : 0;
                @endphp
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-0.5 w-12">
                        <span class="text-xs font-medium text-gray-700">{{ $rating }}</span>
                        <i class="fas fa-star text-yellow-400 text-xs"></i>
                    </div>
                    <div class="flex-1 bg-gray-200 rounded-full h-1.5">
                        <div class="bg-yellow-400 h-1.5 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                    <span class="text-xs text-gray-600 w-8 text-right">{{ $count }}</span>
                </div>
            @endfor
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex flex-col lg:flex-row gap-2">
            <!-- Search -->
            <div class="flex-1">
                <div class="relative">
                    <input type="text" placeholder="Search reviews..." 
                           class="w-full pl-8 pr-3 py-1.5 text-sm rounded border border-gray-300 focus:outline-none focus:ring-1 focus:ring-green-500">
                    <span class="absolute left-2 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </span>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="flex gap-1">
                <select class="px-2 py-1.5 border border-gray-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-green-500">
                    <option>All Ratings</option>
                    <option>5 Stars</option>
                    <option>4 Stars</option>
                    <option>3 Stars</option>
                </select>
                
                <select class="px-2 py-1.5 border border-gray-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-green-500">
                    <option>All Time</option>
                    <option>This Month</option>
                </select>
                
                <button class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <!-- Desktop Table Header -->
        <div class="hidden lg:block bg-gray-50 px-3 py-2 border-b border-gray-200">
            <div class="grid grid-cols-12 gap-2 text-xs font-medium text-gray-600">
                <div class="col-span-3">Customer & Rating</div>
                <div class="col-span-4">Review</div>
                <div class="col-span-2">Order Details</div>
                <div class="col-span-1">Date</div>
                <div class="col-span-2">Actions</div>
            </div>
        </div>

        <!-- Reviews List -->
        <div class="divide-y divide-gray-200">
            @if(count($reviews) > 0)
                @foreach($reviews as $review)
            <!-- Desktop View -->
            <div class="hidden lg:block px-3 py-2 hover:bg-gray-50 transition-colors">
                <div class="grid grid-cols-12 gap-2 items-start text-xs">
                    <div class="col-span-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">
                                    @if($review->customer)
                                        {{ $review->customer->first_name }} {{ $review->customer->last_name }}
                                    @else
                                        Unknown
                                    @endif
                                </p>
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star text-yellow-400 text-xs"></i>
                                        @else
                                            <i class="far fa-star text-gray-300 text-xs"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-4">
                        <p class="text-gray-800">{{ $review->description ?? $review->review ?? 'No review text' }}</p>
                        @if($review->restaurant_response ?? false)
                            <div class="bg-gray-50 p-1.5 rounded mt-1">
                                <div class="flex items-center gap-1">
                                    <i class="fas fa-reply text-green-600 text-xs"></i>
                                    <span class="text-xs font-medium text-gray-700">Response</span>
                                </div>
                                <p class="text-xs text-gray-700">{{ $review->restaurant_response }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-800">{{ $review->order_items ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">Order #{{ $review->order_id ?? 'N/A' }}</p>
                    </div>
                    <div class="col-span-1">
                        <span class="text-gray-600">{{ $review->created_at ? $review->created_at->format('M d') : 'N/A' }}</span>
                    </div>
                    <div class="col-span-2">
                        <div class="flex gap-0.5">
                            @if(!($review->restaurant_response ?? false))
                                <button class="px-1.5 py-0.5 bg-green-500 text-white text-xs rounded hover:bg-green-600" title="Respond">
                                    <i class="fas fa-reply"></i>
                                </button>
                            @endif
                            <button class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="px-1.5 py-0.5 bg-orange-500 text-white text-xs rounded hover:bg-orange-600" title="Flag">
                                <i class="fas fa-flag"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile View -->
            <div class="lg:hidden p-4 border-b border-gray-200">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">
                                @if($review->customer)
                                    {{ $review->customer->first_name }} {{ $review->customer->last_name }}
                                @else
                                    Unknown Customer
                                @endif
                            </p>
                            <div class="flex items-center gap-1 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star text-yellow-400 text-xs"></i>
                                    @else
                                        <i class="far fa-star text-gray-300 text-xs"></i>
                                    @endif
                                @endfor
                                <span class="text-xs text-gray-600 ml-1">{{ $review->rating }}/5</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-sm text-gray-600">{{ $review->created_at ? $review->created_at->format('M d, Y') : 'N/A' }}</span>
                        @if($review->verified ?? false)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                <i class="fas fa-check-circle mr-1"></i> Verified
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <p class="text-sm text-gray-800 mb-2">{{ $review->description ?? $review->review ?? 'No review text' }}</p>
                    @if($review->restaurant_response ?? false)
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="fas fa-reply text-green-600 text-xs"></i>
                                <span class="text-xs font-medium text-gray-700">Restaurant Response</span>
                            </div>
                            <p class="text-sm text-gray-700">{{ $review->restaurant_response }}</p>
                        </div>
                    @endif
                </div>
                
                <div class="space-y-1 mb-3">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-shopping-bag text-orange-500 w-4"></i>
                        <span class="text-sm text-gray-800">{{ $review->order_items ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-hashtag text-gray-500 w-4"></i>
                        <span class="text-sm text-gray-800">Order #{{ $review->order_id ?? 'N/A' }}</span>
                    </div>
                </div>
                
                <div class="flex gap-2">
                    @if(!($review->restaurant_response ?? false))
                        <button class="flex-1 px-3 py-2 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition flex items-center justify-center gap-1">
                            <i class="fas fa-reply"></i> Respond
                        </button>
                    @endif
                    <button class="px-3 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="px-3 py-2 bg-orange-500 text-white text-sm rounded-lg hover:bg-orange-600 transition">
                        <i class="fas fa-flag"></i>
                    </button>
                </div>
            </div>
                @endforeach
            @else
                <!-- Empty State -->
                <div class="p-8 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-800 mb-2">No reviews yet</h3>
                    <p class="text-gray-600 mb-4">Be the first to review this restaurant!</p>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-plus mr-2"></i>Write a Review
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-xs text-gray-600">
                @if($totalReviews > 0)
                    {{ $totalReviews }} review{{ $totalReviews != 1 ? 's' : '' }}
                @else
                    No reviews
                @endif
            </div>
            @if($totalReviews > 10)
            <div class="flex gap-1">
                <button class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-2 py-1 bg-green-600 text-white rounded text-xs">1</button>
                <button class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
