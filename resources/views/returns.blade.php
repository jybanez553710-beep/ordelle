@extends('layouts.app')
@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Returns & Refunds</h1>
        <p class="text-[14px] text-[#8D758B]">Track cancelled orders and returned inventory.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden">
    <!-- Search & Date Filters -->
    <div class="p-5 border-b border-[#FCE4EC] bg-white flex flex-col md:flex-row justify-between items-center gap-4">
        <form action="/returns" method="GET" class="flex items-center bg-[#FFF5F8] rounded-xl px-4 py-2 w-full md:w-[350px] border border-[#FCE4EC]">
            <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Customer or Order ID..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
            @if(request('start_date')) <input type="hidden" name="start_date" value="{{ request('start_date') }}"> @endif
            @if(request('end_date')) <input type="hidden" name="end_date" value="{{ request('end_date') }}"> @endif
            <button type="submit" class="hidden">Search</button>
        </form>

        <form action="/returns" method="GET" class="flex items-end space-x-3 w-full md:w-auto">
            @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
            <div>
                <label class="block text-[10px] font-bold text-[#8D758B] mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[12px] rounded-lg px-3 py-1.5 outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-[#8D758B] mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[12px] rounded-lg px-3 py-1.5 outline-none">
            </div>
            <button type="submit" class="bg-[#F06292] text-white text-[12px] font-bold px-4 py-2 rounded-lg hover:bg-[#D81B60] transition">Filter</button>
        </form>
    </div>

    <table class="w-full text-left whitespace-nowrap">
        <thead>
            <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                <th class="py-4 px-6 font-bold">Order ID</th>
                <th class="py-4 px-6 font-bold">Customer</th>
                <th class="py-4 px-6 font-bold">Date Cancelled</th>
                <th class="py-4 px-6 font-bold">Refund Amount</th>
                <th class="py-4 px-6 font-bold">Status</th>
            </tr>
        </thead>
        <tbody class="text-[13px] text-[#4A244A]">
            @forelse($returns as $return)
            <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                <td class="py-4 px-6 text-[#F06292] font-bold font-mono text-[14px]">#ORD-{{ $return->order_id }}</td>
                <td class="py-4 px-6 font-bold">{{ $return->customer_name }}</td>
                <td class="py-4 px-6 text-[#8D758B]">{{ \Carbon\Carbon::parse($return->order_date)->format('M d, Y') }}</td>
                <td class="py-4 px-6 font-bold text-red-500">₱{{ number_format($return->total_amount, 2) }}</td>
                <td class="py-4 px-6"><span class="px-3 py-1 bg-[#FFEBEE] text-[#E57373] text-[10px] font-bold rounded uppercase tracking-wide">Returned</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-8 text-[#8D758B]">No returns found matching your criteria.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $returns->links() }}
</div>
@endsection