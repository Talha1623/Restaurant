@extends('layouts.app')

@section('title', 'Order #' . ($order->order_number ?? $order->id))
@section('content')
<div class="max-w-4xl mx-auto p-4 space-y-3">
    <div class="flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800">Order Details - #{{ $order->order_number ?? $order->id }}</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="bg-white border rounded p-3">
            <h2 class="text-sm font-semibold text-gray-700 mb-2">Customer</h2>
            <p class="text-sm text-gray-800">{{ $order->customer->first_name ?? '' }} {{ $order->customer->last_name ?? '' }}</p>
            <p class="text-xs text-gray-600">{{ $order->customer->phone ?? '-' }}</p>
            <p class="text-xs text-gray-600">{{ $order->customer->email ?? '-' }}</p>
        </div>
        <div class="bg-white border rounded p-3">
            <h2 class="text-sm font-semibold text-gray-700 mb-2">Restaurant</h2>
            <p class="text-sm text-gray-800">{{ $order->restaurant->business_name ?? '-' }}</p>
            <p class="text-xs text-gray-600">{{ $order->restaurant->phone ?? '-' }}</p>
        </div>
    </div>

    <div class="bg-white border rounded p-3">
        <h2 class="text-sm font-semibold text-gray-700 mb-2">Items</h2>
        <div class="divide-y">
            @foreach($order->orderItems as $item)
                <div class="py-2 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-medium text-gray-800">{{ $item->quantity }} x {{ $item->menu->name ?? 'Item' }}</p>
                        @php
                            $addonsRaw = $item->formatted_addons ?? [];
                            $addons = is_array($addonsRaw)
                                ? $addonsRaw
                                : (is_string($addonsRaw) && strlen($addonsRaw) ? [$addonsRaw] : []);
                        @endphp
                        @if(!empty($addons))
                            <p class="text-xs text-gray-600">+ {{ implode(', ', $addons) }}</p>
                        @endif
                        @if(!empty($item->special_instructions))
                            <p class="text-xs text-orange-600">Note: {{ $item->special_instructions }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">£{{ number_format((float)$item->total_price, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white border rounded p-3">
        <h2 class="text-sm font-semibold text-gray-700 mb-2">Summary</h2>
        <div class="text-sm space-y-1">
            <div class="flex justify-between"><span>Subtotal</span><span>£{{ number_format((float)$order->subtotal, 2) }}</span></div>
            <div class="flex justify-between"><span>Delivery Fee</span><span>£{{ number_format((float)$order->delivery_fee, 2) }}</span></div>
            <div class="flex justify-between font-semibold"><span>Total</span><span>£{{ number_format((float)$order->total, 2) }}</span></div>
        </div>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('orders.print', $order->id) }}" target="_blank" class="px-3 py-1.5 bg-orange-600 text-white rounded text-sm hover:bg-orange-700">
            <i class="fas fa-print"></i> Print
        </a>
    </div>
</div>
@endsection


