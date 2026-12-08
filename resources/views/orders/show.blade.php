@extends('layouts.app')
@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Receipt: #ORD-{{ $order->order_id }}</h1>
        <p class="text-[14px] text-[#8D758B]">Customer: <strong class="text-[#4A244A]">{{ $order->customer_name }}</strong> | Date: {{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y h:i A') }}</p>
    </div>
    <a href="/orders" class="text-[#8D758B] hover:text-[#F06292] text-[13px] font-bold transition">&larr; Back to Orders</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden max-w-2xl">
    <div class="p-6 border-b border-[#FCE4EC] bg-[#FFF5F8]">
        <h3 class="text-[18px] font-bold text-[#4A244A] font-serif-custom">Items Purchased</h3>
    </div>
    <table class="w-full text-left">
        <thead>
            <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC]">
                <th class="py-4 px-6 font-bold">Product</th>
                <th class="py-4 px-6 font-bold">Price</th>
                <th class="py-4 px-6 font-bold text-center">Qty</th>
                <th class="py-4 px-6 font-bold text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody class="text-[13px] text-[#4A244A]">
            @foreach($items as $item)
            <tr class="border-b border-[#FCE4EC]/50">
                <td class="py-4 px-6 font-bold">{{ $item->product_name }}</td>
                <td class="py-4 px-6">₱{{ number_format($item->unit_price, 2) }}</td>
                <td class="py-4 px-6 text-center">{{ $item->quantity }}</td>
                <td class="py-4 px-6 text-right font-bold">₱{{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Receipt Totals with VAT -->
    <div class="p-6 bg-[#FFF5F8] border-t border-[#FCE4EC]">
        <div class="flex justify-between items-center mb-2">
            <span class="text-[13px] font-bold text-[#8D758B]">Subtotal:</span>
            <span class="text-[14px] font-bold text-[#4A244A]">₱{{ number_format($subtotal, 2) }}</span>
        </div>
        <div class="flex justify-between items-center mb-4">
            <span class="text-[13px] font-bold text-[#8D758B]">VAT (12%):</span>
            <span class="text-[14px] font-bold text-[#4A244A]">₱{{ number_format($vatAmount, 2) }}</span>
        </div>
        <div class="flex justify-between items-center border-t border-[#FCE4EC] pt-4">
            <span class="text-[14px] font-bold text-[#8D758B]">Total Amount:</span>
            <span class="text-[24px] font-bold text-[#F06292] font-serif-custom">₱{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>
</div>
@endsection