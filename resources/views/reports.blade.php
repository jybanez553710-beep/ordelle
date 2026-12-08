@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Reports & Analytics</h1>
        <p class="text-[14px] text-[#8D758B]">Analyze your top selling makeup products.</p>
    </div>
</div>

<!-- Changed max-w-4xl to w-full so the white box covers the whole page -->
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden w-full">
    <div class="p-5 border-b border-[#FCE4EC] bg-white flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h3 class="text-[18px] font-bold text-[#4A244A] font-serif-custom">Top Selling Products</h3>
        </div>
        
        <form action="/reports" method="GET" class="flex items-end space-x-3 w-full md:w-auto">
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
    
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                    <th class="py-4 px-6 font-bold">Product ID</th>
                    <th class="py-4 px-6 font-bold">Product Name</th>
                    <th class="py-4 px-6 font-bold">Total Sold</th>
                    <th class="py-4 px-6 font-bold">Total Revenue</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#4A244A]" id="reportTableBody">
                @forelse($topProducts as $product)
                <tr class="report-row border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                    <td class="py-4 px-6 text-[#8D758B] font-mono text-[12px]">#PRD-{{ str_pad($product->product_id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-4 px-6 font-bold product-name">{{ $product->product_name }}</td>
                    <td class="py-4 px-6 font-bold text-[#F06292]">{{ $product->total_sold }} units</td>
                    <td class="py-4 px-6 font-bold">₱{{ number_format($product->total_revenue, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-8 text-[#8D758B] text-sm">No sales data available for the selected dates.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Added padding around the pagination so it looks nice inside the full-width box -->
   <div class="p-4 border-t border-[#FCE4EC] bg-white flex justify-center items-center">
    {{ $orders->links() }}
</div>
</div>
@endsection