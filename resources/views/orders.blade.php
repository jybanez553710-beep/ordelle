@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Order Management</h1>
        <p class="text-[14px] text-[#8D758B]">Track, create, and fulfill makeup orders.</p>
    </div>
    @if(auth()->user()->role === 'clerk')
        <a href="/orders/create" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-5 py-2.5 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)] flex items-center">
            <i class="fa-solid fa-plus mr-2 text-[12px]"></i> Create order
        </a>
    @endif
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 font-bold text-sm border border-green-200">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6 font-bold text-sm border border-red-200">{{ session('error') }}</div>
@endif

<!-- Debug Box (Will remove once fixed) -->
@if(session('debug_status'))
    <div class="bg-blue-100 text-blue-800 p-4 rounded-xl mb-6 font-bold text-sm border border-blue-300">
        DEBUG: {{ session('debug_status') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden w-full">
    
    <!-- SEARCH & FILTERS -->
    <form action="{{ url('/orders') }}" method="GET" class="p-5 border-b border-[#FCE4EC] bg-white flex flex-col lg:flex-row justify-between items-center gap-4">
        
        <!-- Search -->
        <div class="flex items-center bg-[#FFF5F8] rounded-xl px-4 py-2 w-full lg:w-[350px] border border-[#FCE4EC]">
            <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search orders or customers..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
        </div>
        
        <!-- Dropdowns & Dates -->
        <div class="flex flex-col md:flex-row items-center gap-3 w-full lg:w-auto">
            
            <!-- Status Dropdown -->
            <select name="status" class="bg-white border border-[#FCE4EC] text-[#4A244A] font-bold text-[13px] rounded-lg px-4 py-2 outline-none cursor-pointer w-full md:w-auto">
                <option value="">All statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <!-- Date Inputs -->
            <div class="flex gap-2 w-full md:w-auto">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[12px] font-medium rounded-lg px-3 py-2 outline-none">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[12px] font-medium rounded-lg px-3 py-2 outline-none">
            </div>

            <!-- Filter Button -->
            <button type="submit" class="bg-[#F06292] text-white text-[13px] font-bold px-6 py-2 rounded-lg hover:bg-[#D81B60] transition w-full md:w-auto whitespace-nowrap">
                Filter
            </button>
        </div>
    </form>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                    <th class="py-4 px-6 font-bold">Order ID</th>
                    <th class="py-4 px-6 font-bold">Customer</th>
                    <th class="py-4 px-6 font-bold">Date</th>
                    <th class="py-4 px-6 font-bold">Total</th>
                    <th class="py-4 px-6 font-bold">Status</th>
                    <th class="py-4 px-6 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#4A244A]">
                @forelse($orders as $order)
                <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                    <td class="py-4 px-6 font-bold">
                        <a href="/orders/{{ $order->order_id }}" class="text-[#F06292] hover:underline font-mono text-[14px]">#ORD-{{ $order->order_id }}</a>
                    </td>
                    <td class="py-4 px-6 font-bold">{{ $order->customer_name }}</td>
                    <td class="py-4 px-6 text-[#8D758B]">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</td>
                    <td class="py-4 px-6 font-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                    <td class="py-4 px-6">
                        @if(strtolower($order->status) == 'pending')
                            <span class="px-3 py-1 bg-[#FFF3E0] text-[#F57C00] text-[10px] font-bold rounded uppercase tracking-wide">Pending</span>
                        @elseif(strtolower($order->status) == 'delivered')
                            <span class="px-3 py-1 bg-[#E8F5E9] text-[#2E7D32] text-[10px] font-bold rounded uppercase tracking-wide">Delivered</span>
                        @elseif(strtolower($order->status) == 'cancelled')
                            <span class="px-3 py-1 bg-[#FFEBEE] text-[#E57373] text-[10px] font-bold rounded uppercase tracking-wide">Cancelled</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right space-x-2">
                        @if(strtolower($order->status) == 'pending' && auth()->user()->role === 'clerk')
                            
                            <form action="/orders/{{ $order->order_id }}/pay" method="POST" class="inline-flex items-center space-x-2 justify-end">
                                @csrf
                                <select name="payment_method" class="bg-white border border-[#FCE4EC] text-[#4A244A] text-[11px] font-bold rounded-lg px-2 py-1.5 outline-none cursor-pointer">
                                    <option value="GCash">GCash</option>
                                    <option value="Maya">Maya</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Credit Card">Credit Card</option>
                                </select>
                                <button type="submit" onclick="this.innerHTML='Wait...'; this.classList.add('opacity-75', 'cursor-wait'); this.form.submit();" class="bg-[#E8F5E9] hover:bg-green-200 text-[#2E7D32] px-3 py-1.5 rounded-lg text-[11px] font-bold transition flex items-center justify-center min-w-[60px]">
                                    Pay
                                </button>
                            </form>

                            <form action="/orders/{{ $order->order_id }}/cancel" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-[#FFEBEE] hover:bg-red-200 text-[#E57373] px-3 py-1.5 rounded-lg text-[11px] font-bold transition">Cancel</button>
                            </form>
                        @else
                            <span class="text-gray-400 text-xs italic">View Only</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-[#8D758B] text-sm">No orders found matching your filters.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- PAGINATION -->
    <div class="p-4 border-t border-[#FCE4EC] bg-white flex justify-center items-center">
    {{ $orders->links() }}
</div>
</div>
@endsection