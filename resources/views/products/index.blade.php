@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Product Catalog</h1>
        <p class="text-[14px] text-[#8D758B]">Manage your makeup inventory and pricing.</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="/products/create" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-5 py-2.5 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)] flex items-center">
            <i class="fa-solid fa-plus mr-2 text-[12px]"></i> Add Product
        </a>
    @endif
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 font-bold text-sm border border-green-200">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6 font-bold text-sm border border-red-200">{{ session('error') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden">
    <div class="p-5 border-b border-[#FCE4EC] bg-white flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center space-x-4 w-full md:w-auto">
            <form action="/products" method="GET" class="flex items-center bg-[#FFF5F8] rounded-xl px-4 py-2 w-full md:w-[300px] border border-[#FCE4EC]">
                <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name or ID..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('archived')) <input type="hidden" name="archived" value="true"> @endif
                <button type="submit" class="hidden">Search</button>
            </form>
            
            <!-- 🚀 ARCHIVE CHECKBOX (Admin Only) -->
            @if(auth()->user()->role === 'admin')
                <form action="/products" method="GET" class="flex items-center">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="archived" value="true" onchange="this.form.submit()" {{ request('archived') == 'true' ? 'checked' : '' }} class="w-4 h-4 text-[#F06292] bg-gray-100 border-gray-300 rounded focus:ring-[#F06292] cursor-pointer">
                        <span class="ml-2 text-[12px] font-bold text-[#8D758B]">Show Archived</span>
                    </label>
                </form>
            @endif
        </div>

        <div class="flex space-x-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0 custom-scrollbar">
            <a href="/products{{ request('search') ? '?search='.request('search') : '' }}" class="px-4 py-2 rounded-xl text-[12px] font-bold transition whitespace-nowrap {{ !request('category') ? 'bg-[#F06292] text-white shadow-md' : 'bg-[#FFF5F8] text-[#8D758B] hover:bg-[#FCE4EC]' }}">All Products</a>
            @foreach($categories as $cat)
                <a href="/products?category={{ $cat->name }}{{ request('search') ? '&search='.request('search') : '' }}" class="px-4 py-2 rounded-xl text-[12px] font-bold transition whitespace-nowrap {{ request('category') == $cat->name ? 'bg-[#F06292] text-white shadow-md' : 'bg-[#FFF5F8] text-[#8D758B] hover:bg-[#FCE4EC]' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                    <th class="py-4 px-6 font-bold">Product ID</th>
                    <th class="py-4 px-6 font-bold">Product Name</th>
                    <th class="py-4 px-6 font-bold">Category</th>
                    <th class="py-4 px-6 font-bold">Price</th>
                    <th class="py-4 px-6 font-bold">Stock</th>
                    <th class="py-4 px-6 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#4A244A]">
                @forelse($products as $product)
                <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition {{ $product->deleted_at ? 'opacity-60 bg-gray-50' : '' }}">
                    <td class="py-4 px-6 text-[#8D758B] font-mono text-[12px]">#PRD-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-4 px-6 font-bold">{{ $product->name }}</td>
                    <td class="py-4 px-6 font-medium">
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-[11px] font-bold">{{ $product->category_name }}</span>
                    </td>
                    <td class="py-4 px-6 font-bold">₱{{ number_format($product->price, 2) }}</td>
                    <td class="py-4 px-6">
                        @if($product->stock_quantity < 15)
                            <span class="text-red-500 font-bold">{{ $product->stock_quantity }}</span>
                        @else
                            {{ $product->stock_quantity }}
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right space-x-2">
                        @if(auth()->user()->role === 'admin')
                            @if($product->deleted_at)
                                <!-- Restore Button if Archived -->
                                <form action="/products/{{ $product->id }}/restore" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-[#E8F5E9] hover:bg-green-200 text-[#2E7D32] px-3 py-1.5 rounded-lg text-[11px] font-bold transition">Restore</button>
                                </form>
                            @else
                                <!-- Edit and Archive Buttons if Active -->
                                <a href="/products/{{ $product->id }}/edit" class="inline-block bg-[#FFF5F8] hover:bg-[#FCE4EC] text-[#F06292] px-3 py-1.5 rounded-lg text-[11px] font-bold transition border border-[#FCE4EC]">Edit</a>
                                <form action="/products/{{ $product->id }}/archive" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to archive this product?');">
                                    @csrf
                                    <button type="submit" class="bg-[#FFEBEE] hover:bg-red-200 text-[#E57373] px-3 py-1.5 rounded-lg text-[11px] font-bold transition">Archive</button>
                                </form>
                            @endif
                        @else
                            <span class="text-gray-400 text-[11px] italic font-medium">Read Only</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-[#8D758B] text-sm">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection