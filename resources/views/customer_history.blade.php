@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Customer Profile</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">{{ $customer->name }}'s Purchase Log</h1>
        <p class="text-[14px] text-[#8D758B]">View all transactions and orders made by this customer.</p>
    </div>
    <a href="/sales" class="text-[13px] font-bold text-[#8D758B] hover:text-[#4A244A] transition-colors flex items-center bg-white px-4 py-2 rounded-xl border border-[#FCE4EC] shadow-sm">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Sales
    </a>
</div>

<!-- Customer Info Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#FCE4EC]">
        <p class="text-[11px] font-bold text-[#8D758B] uppercase tracking-wider mb-1">Email Address</p>
        <p class="text-[15px] font-bold text-[#4A244A]">{{ $customer->email ?? 'N/A' }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#FCE4EC]">
        <p class="text-[11px] font-bold text-[#8D758B] uppercase tracking-wider mb-1">Phone Number</p>
        <p class="text-[15px] font-bold text-[#4A244A]">{{ $customer->phone ?? 'N/A' }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#FCE4EC]">
        <p class="text-[11px] font-bold text-[#8D758B] uppercase tracking-wider mb-1">Total Orders</p>
        <p class="text-[15px] font-bold text-[#4A244A]">{{ $orders->total() }} Orders</p>
    </div>
</div>

<!-- Purchase History Table -->
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden w-full">
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                    <th class="py-4 px-6 font-bold">Order ID</th>
                    <th class="py-4 px-6 font-bold">Date Placed</th>
                    <th class="py-4 px-6 font-bold">Processed By</th>
                    <th class="py-4 px-6 font-bold">Total Amount</th>
                    <th class="py-4 px-6 font-bold">Status</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#4A244A]">
                @forelse($orders as $order)
                <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                    <td class="py-4 px-6 font-bold">
                        <a href="/orders/{{ $order->order_id }}" class="text-[#F06292] hover:underline font-mono text-[14px]">#ORD-{{ $order->order_id }}</a>
                    </td>
                    <td class="py-4 px-6 text-[#8D758B]">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y h:i A') }}</td>
                    <td class="py-4 px-6 font-medium">{{ $order->processed_by }}</td>
                    <td class="py-4 px-6 font-bold text-[#4A244A]">₱{{ number_format($order->total_amount, 2) }}</td>
                    <td class="py-4 px-6">
                        @if(strtolower($order->status) == 'delivered')
                            <span class="px-3 py-1 bg-[#E8F5E9] text-[#2E7D32] text-[10px] font-bold rounded uppercase tracking-wide">Delivered</span>
                        @elseif(strtolower($order->status) == 'pending')
                            <span class="px-3 py-1 bg-[#FFF3E0] text-[#F57C00] text-[10px] font-bold rounded uppercase tracking-wide">Pending</span>
                        @else
                            <span class="px-3 py-1 bg-[#FFEBEE] text-[#E57373] text-[10px] font-bold rounded uppercase tracking-wide">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-[#8D758B] text-sm">No purchase history found for this customer.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-[#FCE4EC] bg-white">
        {{ $orders->links() }}
    </div>
</div>
@endsection