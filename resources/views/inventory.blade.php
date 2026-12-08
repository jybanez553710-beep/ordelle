@extends('layouts.app')
@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Inventory Management</h1>
        <p class="text-[14px] text-[#8D758B]">Monitor stock levels and prevent shortages.</p>
    </div>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden">
    <!-- Search Bar -->
    <div class="p-5 border-b border-[#FCE4EC] bg-white">
        <form action="/inventory" method="GET" class="flex items-center bg-[#FFF5F8] rounded-xl px-4 py-2 w-full md:w-[350px] border border-[#FCE4EC]">
            <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
            <button type="submit" class="hidden">Search</button>
        </form>
    </div>

    <table class="w-full text-left whitespace-nowrap">
        <thead>
            <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                <th class="py-4 px-6 font-bold">Product ID</th>
                <th class="py-4 px-6 font-bold">Product</th>
                <th class="py-4 px-6 font-bold">Current Stock</th>
                <th class="py-4 px-6 font-bold">Status</th>
                <th class="py-4 px-6 font-bold text-right">Action</th>
            </tr>
        </thead>
        <tbody class="text-[13px] text-[#4A244A]">
            @forelse($products as $product)
            <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                <td class="py-4 px-6 text-[#8D758B] font-mono text-[12px]">#PRD-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="py-4 px-6 font-bold">{{ $product->name }}</td>
                <td class="py-4 px-6 font-bold text-[16px]">{{ $product->stock_quantity }}</td>
                <td class="py-4 px-6">
                    @if($product->stock_quantity < 15)
                        <span class="px-3 py-1 bg-[#FFEBEE] text-[#E57373] text-[10px] font-bold rounded uppercase tracking-wide">Low Stock</span>
                    @else
                        <span class="px-3 py-1 bg-[#E8F5E9] text-[#2E7D32] text-[10px] font-bold uppercase tracking-wide rounded">In Stock</span>
                    @endif
                </td>
                <td class="py-4 px-6 text-right">
                    <a href="/products/{{ $product->id }}/edit" class="bg-[#FFF5F8] hover:bg-[#FCE4EC] text-[#F06292] px-3 py-1.5 rounded-lg text-[11px] font-bold transition border border-[#FCE4EC]">Adjust Stock</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-8 text-[#8D758B]">No products found matching your search.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection