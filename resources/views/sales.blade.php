@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Sales History</h1>
        <p class="text-[14px] text-[#8D758B]">Review your completed revenue and delivered orders.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden w-full mb-6">
    
    <!-- Merged Search & Date Form -->
    <form action="/sales" method="GET" class="p-5 border-b border-[#FCE4EC] bg-white flex flex-col lg:flex-row justify-between items-center gap-4">
        
        <!-- Search Input -->
        <div class="flex items-center bg-[#FFF5F8] rounded-xl px-4 py-2 w-full lg:w-[350px] border border-[#FCE4EC]">
            <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Customer or Order ID..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
        </div>

        <!-- Dates & Filter Button -->
        <div class="flex flex-col md:flex-row items-end gap-3 w-full lg:w-auto">
            <div class="w-full md:w-auto">
                <label class="block text-[10px] font-bold text-[#8D758B] mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[12px] font-medium rounded-lg px-3 py-2 outline-none">
            </div>
            <div class="w-full md:w-auto">
                <label class="block text-[10px] font-bold text-[#8D758B] mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[12px] font-medium rounded-lg px-3 py-2 outline-none">
            </div>
            <button type="submit" class="bg-[#F06292] text-white text-[13px] font-bold px-6 py-2 rounded-lg hover:bg-[#D81B60] transition w-full md:w-auto whitespace-nowrap shadow-sm">
                Filter
            </button>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                    <th class="py-4 px-6 font-bold">Order ID</th>
                    <th class="py-4 px-6 font-bold">Customer</th>
                    <th class="py-4 px-6 font-bold">Date</th>
                    <th class="py-4 px-6 font-bold">Revenue</th>
                    <th class="py-4 px-6 font-bold">Status</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#4A244A]">
                @forelse($sales as $sale)
                <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                    <td class="py-4 px-6 text-[#F06292] font-bold font-mono text-[14px]">
                        #ORD-{{ $sale->order_id }}
                    </td>
                    <td class="py-4 px-6 font-bold">
                        <!-- Fixed Link for Purchase History -->
                        <a href="{{ route('customers.history', $sale->customer_name) }}" class="hover:text-[#F06292] hover:underline transition-colors" title="View Purchase History">
                            {{ $sale->customer_name }}
                        </a>
                    </td>
                    <td class="py-4 px-6 text-[#8D758B]">
                        {{ \Carbon\Carbon::parse($sale->order_date)->format('M d, Y') }}
                    </td>
                    <td class="py-4 px-6 font-bold text-green-600">
                        ₱{{ number_format($sale->total_amount, 2) }}
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 bg-[#E8F5E9] text-[#2E7D32] text-[10px] font-bold rounded uppercase tracking-wide">Delivered</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-[#8D758B] text-sm">No completed sales found matching your filters.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
       <!-- Pagination -->
    <div class="p-4 border-t border-[#FCE4EC] bg-white flex justify-center items-center">
        {{ $sales->links() }}
    </div>
</div>
@endsection