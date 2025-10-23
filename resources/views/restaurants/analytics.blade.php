@extends('layouts.app')

@section('title', $restaurant->name . ' - Analytics')
@section('content')
<div class="max-w-7xl mx-auto space-y-2 p-2">
    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-md font-bold text-gray-800 flex items-center gap-2">
                <a href="{{ route('restaurants.show', $restaurant) }}" class="hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left" style="color: #000000;"></i>
                </a>
                {{ $restaurant->name }} - Analytics
            </h3>
            
            <!-- Time Period Selector -->
            <div class="flex gap-1">
                <button class="px-2 py-1 bg-green-600 text-white text-xs rounded">7 Days</button>
                <button class="px-2 py-1 border border-gray-300 text-xs rounded hover:bg-gray-50">30 Days</button>
                <button class="px-2 py-1 border border-gray-300 text-xs rounded hover:bg-gray-50">3 Months</button>
            </div>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2">
        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Total Revenue</p>
                    <p class="text-xl font-bold text-gray-800">£12,450</p>
                </div>
                <div class="p-1.5 bg-green-100 rounded">
                    <i class="fas fa-pound-sign text-green-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Order Volume -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Order Volume</p>
                    <p class="text-xl font-bold text-gray-800">156</p>
                </div>
                <div class="p-1.5 bg-blue-100 rounded">
                    <i class="fas fa-shopping-bag text-blue-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">Avg Order</p>
                    <p class="text-xl font-bold text-gray-800">£79.8</p>
                </div>
                <div class="p-1.5 bg-purple-100 rounded">
                    <i class="fas fa-calculator text-purple-600 text-sm"></i>
                </div>
            </div>
        </div>

        <!-- Customer Growth -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-600">New Customers</p>
                    <p class="text-xl font-bold text-gray-800">23</p>
                </div>
                <div class="p-1.5 bg-orange-100 rounded">
                    <i class="fas fa-user-plus text-orange-600 text-sm"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue & Order Trends -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold text-gray-800">Revenue Trends</h3>
                <div class="flex gap-1">
                    <button class="px-2 py-0.5 bg-green-600 text-white text-xs rounded">Daily</button>
                    <button class="px-2 py-0.5 border border-gray-300 text-xs rounded hover:bg-gray-50">Weekly</button>
                </div>
            </div>
            <div class="h-40">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Order Volume Chart -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-semibold text-gray-800">Order Volume</h3>
                <div class="flex gap-1">
                    <button class="px-2 py-0.5 bg-green-600 text-white text-xs rounded">Daily</button>
                    <button class="px-2 py-0.5 border border-gray-300 text-xs rounded hover:bg-gray-50">Weekly</button>
                </div>
            </div>
            <div class="h-40">
                <canvas id="orderVolumeChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Peak Hours & Customer Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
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
                    <div class="text-right">
                        <p class="text-xs font-semibold text-gray-800">45 orders</p>
                        <p class="text-xs text-blue-600">£3,580</p>
                    </div>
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
                    <div class="text-right">
                        <p class="text-xs font-semibold text-gray-800">38 orders</p>
                        <p class="text-xs text-orange-600">£3,020</p>
                    </div>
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
                    <div class="text-right">
                        <p class="text-xs font-semibold text-gray-800">12 orders</p>
                        <p class="text-xs text-gray-600">£950</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Segments -->
        <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-800 mb-2">Customer Segments</h3>
            <div class="h-40">
                <canvas id="customerChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Menu Performance -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-semibold text-gray-800">Top Menu Items</h3>
            <div class="flex gap-1">
                <button class="px-2 py-0.5 bg-green-600 text-white text-xs rounded">Revenue</button>
                <button class="px-2 py-0.5 border border-gray-300 text-xs rounded hover:bg-gray-50">Orders</button>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
            <!-- Top Items by Revenue -->
            <div>
                <h4 class="text-xs font-medium text-gray-700 mb-2">By Revenue</h4>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 bg-orange-100 rounded flex items-center justify-center">
                                <i class="fas fa-hamburger text-orange-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">Fish & Chips</p>
                                <p class="text-xs text-gray-600">£12.99</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-gray-800">£1,558</p>
                            <p class="text-xs text-green-600">120 orders</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 bg-red-100 rounded flex items-center justify-center">
                                <i class="fas fa-pepper-hot text-red-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">Chicken Tikka</p>
                                <p class="text-xs text-gray-600">£14.99</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-gray-800">£1,199</p>
                            <p class="text-xs text-green-600">80 orders</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 bg-green-100 rounded flex items-center justify-center">
                                <i class="fas fa-drumstick-bite text-green-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">Roast Beef</p>
                                <p class="text-xs text-gray-600">£18.50</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-gray-800">£1,110</p>
                            <p class="text-xs text-green-600">60 orders</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Items by Orders -->
            <div>
                <h4 class="text-xs font-medium text-gray-700 mb-2">By Order Count</h4>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 bg-orange-100 rounded flex items-center justify-center">
                                <i class="fas fa-hamburger text-orange-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">Fish & Chips</p>
                                <p class="text-xs text-gray-600">£12.99</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-gray-800">120 orders</p>
                            <p class="text-xs text-blue-600">£1,558</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 bg-red-100 rounded flex items-center justify-center">
                                <i class="fas fa-pepper-hot text-red-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">Chicken Tikka</p>
                                <p class="text-xs text-gray-600">£14.99</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-gray-800">80 orders</p>
                            <p class="text-xs text-blue-600">£1,199</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 bg-yellow-100 rounded flex items-center justify-center">
                                <i class="fas fa-ice-cream text-yellow-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-800">Toffee Pudding</p>
                                <p class="text-xs text-gray-600">£6.99</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-gray-800">75 orders</p>
                            <p class="text-xs text-blue-600">£524</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Day of Week Performance -->
    <div class="bg-white rounded-lg shadow p-2 border border-gray-200">
        <h3 class="text-sm font-semibold text-gray-800 mb-2">Day of Week Performance</h3>
        <div class="h-40">
            <canvas id="dayOfWeekChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Revenue (£)',
                data: [1200, 1900, 1500, 2500, 2200, 1800, 2300],
                borderColor: '#00d03c',
                backgroundColor: 'rgba(0, 208, 60, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Revenue (£)'
                    }
                }
            }
        }
    });

    // Order Volume Chart
    const orderCtx = document.getElementById('orderVolumeChart').getContext('2d');
    new Chart(orderCtx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Orders',
                data: [15, 24, 19, 32, 28, 23, 30],
                backgroundColor: '#083344',
                borderColor: '#083344',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Orders'
                    }
                }
            }
        }
    });

    // Customer Segments Chart
    const customerCtx = document.getElementById('customerChart').getContext('2d');
    new Chart(customerCtx, {
        type: 'doughnut',
        data: {
            labels: ['New Customers', 'Returning Customers', 'VIP Customers'],
            datasets: [{
                data: [35, 50, 15],
                backgroundColor: ['#00d03c', '#083344', '#f59e0b'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Day of Week Chart
    const dayCtx = document.getElementById('dayOfWeekChart').getContext('2d');
    new Chart(dayCtx, {
        type: 'bar',
        data: {
            labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            datasets: [{
                label: 'Revenue (£)',
                data: [1200, 1900, 1500, 2500, 2200, 1800, 2300],
                backgroundColor: 'rgba(0, 208, 60, 0.8)',
                borderColor: '#00d03c',
                borderWidth: 1
            }, {
                label: 'Orders',
                data: [15, 24, 19, 32, 28, 23, 30],
                backgroundColor: 'rgba(8, 51, 68, 0.8)',
                borderColor: '#083344',
                borderWidth: 1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Revenue (£)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Orders'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
});
</script>
@endsection
