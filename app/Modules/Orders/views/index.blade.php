@extends('layouts.app')

@section('title', 'My orders')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-2xl font-bold">My orders</h1>

    <form method="GET" action="{{ route('orders.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
        <input
            type="search"
            name="q"
            value="{{ $search ?? '' }}"
            placeholder="Search by order # or product..."
            aria-label="Search orders"
            class="flex-1 sm:w-72 border rounded px-3 py-2 text-sm bg-white"
        >
        <button type="submit" class="px-4 py-2 rounded bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">
            Search
        </button>
        @if (($search ?? '') !== '')
            <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded border text-sm text-gray-700 hover:bg-gray-100">
                Clear
            </a>
        @endif
    </form>
</div>

@if ($orders->isEmpty())
    @if (($search ?? '') !== '')
        <div class="bg-white rounded shadow p-6 text-center">
            <p class="text-gray-700 font-medium">No orders found matching "{{ $search }}".</p>
            <p class="text-sm text-gray-500 mt-1">Try searching with a different order number (e.g., ORD-000012 or 12) or product name.</p>
            <a href="{{ route('orders.index') }}" class="inline-block mt-4 px-4 py-2 rounded bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">
                Clear search
            </a>
        </div>
    @else
        <p>No orders yet.</p>
    @endif
@else
    <table class="w-full bg-white rounded shadow text-sm">
        <thead class="text-left border-b">
            <tr><th class="p-3">Order</th><th class="p-3">Date</th><th class="p-3">Status</th><th class="p-3">Payment</th><th class="p-3 text-right">Total</th></tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr class="border-b">
                    <td class="p-3 font-medium">
                        <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline">{{ $order->number() }}</a>
                    </td>
                    <td class="p-3">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="p-3 capitalize">{{ $order->status }}</td>
                    <td class="p-3 uppercase">{{ $order->payment_method }}</td>
                    <td class="p-3 text-right">₱{{ number_format($order->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
