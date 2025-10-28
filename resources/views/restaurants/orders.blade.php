@extends('layouts.app')

@section('title', $restaurant->name . ' - Orders')
@section('content')
<div class="max-w-7xl mx-auto space-y-2 p-2">
    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-md font-bold text-gray-800 flex items-center gap-2">
                <a href="{{ route('restaurants.show', $restaurant) }}" class="hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left" style="color: #000000;"></i>
                </a>
                {{ $restaurant->name }} - Orders
            </h3>
            
            <!-- Quick Actions -->
            <button class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition flex items-center gap-1">
                <i class="fas fa-download"></i> Export
            </button>
            <button class="px-2 py-1 bg-orange-600 text-white text-xs rounded hover:bg-orange-700 transition flex items-center gap-1" onclick="testPrint()">
                <i class="fas fa-print"></i> Test Print
            </button>
        </div>
    </div>

    <!-- Orders Statistics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2">
        <!-- Total Orders -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Total Orders</p>
                    <p class="text-xl font-bold text-gray-800">{{ $orders->count() }}</p>
                </div>
                <div class="p-1.5 bg-blue-100 rounded">
                    <i class="fas fa-shopping-bag text-blue-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Today's Orders -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Today's Orders</p>
                    <p class="text-xl font-bold text-gray-800">{{ $todayOrders->count() }}</p>
                </div>
                <div class="p-1.5 bg-green-100 rounded">
                    <i class="fas fa-calendar-day text-green-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Pending</p>
                    <p class="text-xl font-bold text-gray-800">{{ $orders->where('status', 'Pending')->count() }}</p>
                </div>
                <div class="p-1.5 bg-orange-100 rounded">
                    <i class="fas fa-clock text-orange-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Today's Revenue</p>
                    <p class="text-xl font-bold text-gray-800">£{{ number_format($todayRevenue, 2) }}</p>
                </div>
                <div class="p-1.5 bg-purple-100 rounded">
                    <i class="fas fa-pound-sign text-purple-600 text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Analytics Chart -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-semibold text-gray-800">Order Trends</h3>
            <div class="flex gap-1">
                <button class="px-2 py-1 bg-green-600 text-white text-xs rounded">7 Days</button>
                <button class="px-2 py-1 border border-gray-300 text-xs rounded hover:bg-gray-50">30 Days</button>
            </div>
        </div>
        <div class="h-40">
            <canvas id="ordersChart"></canvas>
        </div>
    </div>

    <!-- Popular Items & Peak Hours -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
        <!-- Popular Items -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-800 mb-2">Popular Items</h3>
            <div class="space-y-2">
                @forelse($popularItems as $index => $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded flex items-center justify-center
                                @if($index === 0) bg-orange-100 @elseif($index === 1) bg-red-100 @elseif($index === 2) bg-green-100 @elseif($index === 3) bg-blue-100 @else bg-purple-100 @endif">
                                <i class="fas 
                                    @if($index === 0) fa-hamburger text-orange-600
                                    @elseif($index === 1) fa-pepper-hot text-red-600
                                    @elseif($index === 2) fa-drumstick-bite text-green-600
                                    @elseif($index === 3) fa-pizza-slice text-blue-600
                                    @else fa-utensils text-purple-600 @endif text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">{{ $item['name'] }}</p>
                                <p class="text-xs text-gray-600">{{ $item['price'] }}</p>
                            </div>
                        </div>
                        <p class="text-xs font-semibold text-gray-800">{{ $item['orders'] }} orders</p>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <p class="text-xs text-gray-500">No popular items yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Peak Hours -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-800 mb-2">Peak Hours</h3>
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 bg-blue-100 rounded flex items-center justify-center">
                            <i class="fas fa-sun text-blue-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-800">12 PM - 2 PM</p>
                            <p class="text-xs text-gray-600">Lunch</p>
                        </div>
                    </div>
                    <p class="text-xs font-semibold text-gray-800">15 orders</p>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 bg-orange-100 rounded flex items-center justify-center">
                            <i class="fas fa-moon text-orange-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-800">7 PM - 9 PM</p>
                            <p class="text-xs text-gray-600">Dinner</p>
                        </div>
                    </div>
                    <p class="text-xs font-semibold text-gray-800">12 orders</p>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 bg-gray-100 rounded flex items-center justify-center">
                            <i class="fas fa-clock text-gray-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-800">3 PM - 5 PM</p>
                            <p class="text-xs text-gray-600">Afternoon</p>
                        </div>
                    </div>
                    <p class="text-xs font-semibold text-gray-800">4 orders</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex flex-col lg:flex-row gap-2">
            <!-- Search -->
            <div class="flex-1">
                <div class="relative">
                    <input type="text" placeholder="Search orders..." 
                           class="w-full pl-8 pr-3 py-1.5 text-sm rounded border border-gray-300 focus:outline-none focus:ring-1 focus:ring-green-500">
                    <span class="absolute left-2 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </span>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="flex gap-1">
                <select class="px-2 py-1.5 border border-gray-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-green-500">
                    <option>All Status</option>
                    <option>Pending</option>
                    <option>Preparing</option>
                    <option>Ready</option>
                    <option>Delivered</option>
                </select>
                
                <select class="px-2 py-1.5 border border-gray-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-green-500">
                    <option>Today</option>
                    <option>This Week</option>
                    <option>This Month</option>
                </select>
                
                <button class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-xs">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                <label for="selectAll" class="text-xs font-medium text-gray-700">Select All</label>
                <span class="text-xs text-gray-500">(0 selected)</span>
            </div>
            <div class="flex gap-1">
                <button class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">
                    <i class="fas fa-check"></i> Ready
                </button>
                <button class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition">
                    <i class="fas fa-truck"></i> Assign
                </button>
                <button class="px-2 py-1 bg-purple-600 text-white text-xs rounded hover:bg-purple-700 transition" onclick="window.open('/test-print', '_blank', 'width=800,height=600')">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>

    <!-- Orders List -->
    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <!-- Desktop Table Header -->
        <div class="hidden lg:block bg-gray-50 px-3 py-2 border-b border-gray-200">
            <div class="grid grid-cols-12 gap-2 text-xs font-medium text-gray-600">
                <div class="col-span-1">Select</div>
                <div class="col-span-2">Order ID</div>
                <div class="col-span-2">Customer</div>
                <div class="col-span-2">Items</div>
                <div class="col-span-1">Amount</div>
                <div class="col-span-1">Status</div>
                <div class="col-span-1">Time</div>
                <div class="col-span-2">Actions</div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="divide-y divide-gray-200">
            @foreach($orders as $order)
            <!-- Desktop View -->
            <div class="hidden lg:block px-3 py-2 hover:bg-gray-50 transition-colors">
                <div class="grid grid-cols-12 gap-2 items-center text-xs">
                    <div class="col-span-1">
                        <input type="checkbox" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    </div>
                    <div class="col-span-2">
                        <span class="font-semibold text-gray-800">#{{ $order['id'] }}</span>
                        @if($order['status'] === 'Pending')
                            <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse inline-block ml-1"></span>
                        @endif
                    </div>
                    <div class="col-span-2">
                        <p class="font-medium text-gray-800">{{ $order['customer'] }}</p>
                        <p class="text-xs text-gray-500">{{ $order['phone'] }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-800">{{ $order['items'] }}</p>
                        <p class="text-xs text-gray-500">{{ $order['quantity'] }} items</p>
                    </div>
                    <div class="col-span-1">
                        <span class="font-semibold text-gray-800">£{{ $order['amount'] }}</span>
                    </div>
                    <div class="col-span-1">
                        <span class="px-1.5 py-0.5 text-xs rounded-full {{ $order['status_class'] }}">
                            {{ $order['status'] }}
                        </span>
                    </div>
                    <div class="col-span-1">
                        <span class="text-xs text-gray-600">{{ $order['time'] }}</span>
                    </div>
                    <div class="col-span-2">
                        <div class="flex gap-0.5">
                            <a href="{{ route('orders.show', $order['id']) }}" class="px-1.5 py-0.5 bg-blue-500 text-white text-xs rounded hover:bg-blue-600" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="px-1.5 py-0.5 bg-green-500 text-white text-xs rounded hover:bg-green-600" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="px-1.5 py-0.5 bg-purple-500 text-white text-xs rounded hover:bg-purple-600" title="Call">
                                <i class="fas fa-phone"></i>
                            </button>
                            <button class="px-1.5 py-0.5 bg-orange-500 text-white text-xs rounded hover:bg-orange-600" title="Print" onclick="printOrderDirect({{ $order['id'] }})">
                                <i class="fas fa-print"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile View -->
            <div class="lg:hidden p-4 border-b border-gray-200">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                        <div>
                            <h4 class="font-semibold text-gray-800">Order #{{ $order['id'] }}</h4>
                            <p class="text-sm text-gray-600">{{ $order['time'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs rounded-full {{ $order['status_class'] }}">
                            {{ $order['status'] }}
                        </span>
                        @if($order['status'] === 'Pending')
                            <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse block mt-1"></span>
                        @endif
                    </div>
                </div>
                
                <div class="space-y-2 mb-3">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-user text-blue-500 w-4"></i>
                        <span class="text-sm text-gray-800">{{ $order['customer'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-phone text-green-500 w-4"></i>
                        <span class="text-sm text-gray-800">{{ $order['phone'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-utensils text-orange-500 w-4"></i>
                        <span class="text-sm text-gray-800">{{ $order['items'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-money-bill text-purple-500 w-4"></i>
                        <span class="text-sm font-semibold text-gray-800">PKR {{ $order['amount'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-credit-card text-gray-500 w-4"></i>
                        <span class="text-sm text-gray-800">{{ $order['payment_status'] }}</span>
                    </div>
                    @if(isset($order['special_instructions']))
                    <div class="flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle text-orange-500 w-4"></i>
                        <span class="text-sm text-orange-600">Special: {{ $order['special_instructions'] }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('orders.show', $order['id']) }}" class="px-3 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition flex items-center justify-center gap-1">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <button class="px-3 py-2 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition flex items-center justify-center gap-1">
                        <i class="fas fa-edit"></i> Update
                    </button>
                    <button class="px-3 py-2 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition flex items-center justify-center gap-1">
                        <i class="fas fa-phone"></i> Call
                    </button>
                    <button class="px-3 py-2 bg-orange-500 text-white text-sm rounded-lg hover:bg-orange-600 transition flex items-center justify-center gap-1" onclick="printOrderDirect({{ $order['id'] }})">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-xs text-gray-600">
                Showing 1-10 of 156
            </div>
            <div class="flex gap-1">
                <button class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="px-2 py-1 bg-green-600 text-white rounded text-xs">1</button>
                <button class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">2</button>
                <button class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">3</button>
                <button class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 text-xs">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Global print functions - accessible from onclick events
function printOrderDirect(orderId) {
    console.log('Direct print function called with order ID:', orderId);
    
    // Simple print function - open print page in new window
    const printUrl = `/orders/${orderId}/print`;
    const printWindow = window.open(printUrl, '_blank', 'width=400,height=600');
    
    if (printWindow) {
        console.log('Print window opened successfully!');
    } else {
        console.error('Failed to open print window');
        alert('Failed to open print window. Please check popup blocker.');
    }
}

function printOrder(orderId) {
    console.log('Print function called with order ID:', orderId);
    
    // Show immediate feedback
    alert('Print button clicked for Order ID: ' + orderId);
    
    // Use the proper print route
    const printUrl = `/orders/${orderId}/print`;
    console.log('Opening print URL:', printUrl);
    
    // Try to open print page
    try {
        const newWindow = window.open(printUrl, '_blank', 'width=800,height=600');
        
        if (newWindow) {
            console.log('Print page opened successfully!');
            alert('Print page opened! Check the new window.');
        } else {
            alert('Failed to open print page. Please check if popup blocker is enabled.');
        }
    } catch (error) {
        console.error('Error opening print window:', error);
        alert('Error opening print window: ' + error.message);
    }
}

function printSelectedOrders() {
    const selectedCheckboxes = document.querySelectorAll('input[type="checkbox"]:checked:not(#selectAll)');
    if (selectedCheckboxes.length === 0) {
        alert('Please select orders to print');
        return;
    }
    
    const orderIds = Array.from(selectedCheckboxes).map(checkbox => {
        // Get order ID from the checkbox's parent row
        const row = checkbox.closest('.lg\\:block, .lg\\:hidden');
        const orderIdElement = row.querySelector('span.font-semibold');
        if (orderIdElement) {
            return orderIdElement.textContent.replace('#', '').trim();
        }
        return null;
    }).filter(id => id !== null);
    
    if (orderIds.length === 0) {
        alert('No valid order IDs found');
        return;
    }
    
    // Print each selected order
    orderIds.forEach((orderId, index) => {
        setTimeout(() => {
            printOrderDirect(orderId);
        }, index * 1000); // 1 second delay between each print
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Orders Chart
    const ctx = document.getElementById('ordersChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($last7Days)->pluck('date')) !!},
            datasets: [{
                label: 'Orders',
                data: {!! json_encode(collect($last7Days)->pluck('orders')) !!},
                borderColor: '#00d03c',
                backgroundColor: 'rgba(0, 208, 60, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }, {
                label: 'Revenue (£)',
                data: {!! json_encode(collect($last7Days)->pluck('revenue')) !!},
                borderColor: '#083344',
                backgroundColor: 'rgba(8, 51, 68, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Orders'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Revenue (£)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });

    // Bulk Actions
    const selectAllCheckbox = document.getElementById('selectAll');
    const orderCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(#selectAll)');
    
    selectAllCheckbox.addEventListener('change', function() {
        orderCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    orderCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('input[type="checkbox"]:checked:not(#selectAll)').length;
        document.querySelector('span[class*="text-gray-500"]').textContent = `(${selectedCount} selected)`;
        
        if (selectedCount === orderCheckboxes.length) {
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.checked = false;
        }
    }

    // Real-time updates simulation
    setInterval(function() {
        const pendingOrders = document.querySelectorAll('.animate-pulse');
        pendingOrders.forEach(order => {
            // Simulate status updates
            if (Math.random() > 0.8) {
                order.classList.remove('animate-pulse');
                order.classList.add('bg-green-500');
            }
        });
    }, 5000);

    // Test print function
    function testPrint() {
        alert('Test print function called!');
        
        // Test with a simple URL first
        const testUrl = '/test-print';
        alert('Testing with URL: ' + testUrl);
        
        try {
            const newWindow = window.open(testUrl, '_blank', 'width=800,height=600');
            if (newWindow) {
                alert('Test page opened successfully!');
            } else {
                alert('Failed to open test page. Check popup blocker.');
            }
        } catch (error) {
            alert('Error: ' + error.message);
        }
    }


});
</script>
@endsection
