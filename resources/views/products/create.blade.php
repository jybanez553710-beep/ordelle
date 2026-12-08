@extends('layouts.app')

@section('content')
<!-- Header -->
<div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Catalog Management</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Add New Product</h1>
        <p class="text-[14px] text-[#8D758B]">Add a new makeup item to your catalog.</p>
    </div>
    <div>
        <a href="{{ url('/products') }}" class="inline-flex items-center text-[13px] font-bold text-[#8D758B] hover:text-[#4A244A] transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Products
        </a>
    </div>
</div>

<!-- Full-width Container -->
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden w-full">
    <div class="flex flex-col lg:flex-row">
        
        <!-- Left Side: Form -->
        <div class="p-8 lg:p-12 w-full lg:w-2/3 lg:border-r border-[#FCE4EC]">
            
            @if($errors->any())
                <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/products') }}" method="POST" class="max-w-2xl">
                @csrf
                
                <!-- Product Name -->
                <div class="mb-6">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Product Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Velvet Matte Lipstick" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all placeholder-[#D1C4D1]">
                </div>

                <!-- Category -->
                <div class="mb-6">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Category</label>
                    <div class="relative">
                        <select name="category_id" required class="w-full appearance-none bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl pl-4 pr-10 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all cursor-pointer">
                            <option value="">Select a category</option>
                            <!-- If you have a categories table, loop through them here instead -->
                            <option value="1" {{ old('category_id') == '1' ? 'selected' : '' }}>Lips</option>
                            <option value="2" {{ old('category_id') == '2' ? 'selected' : '' }}>Face</option>
                            <option value="3" {{ old('category_id') == '3' ? 'selected' : '' }}>Eyes</option>
                            <option value="4" {{ old('category_id') == '4' ? 'selected' : '' }}>Skincare</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#F06292]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- SKU -->
                <div class="mb-6">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2">SKU (Unique ID)</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="e.g. LIP-001" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all placeholder-[#D1C4D1]">
                </div>

                <!-- Price & Stock Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Price (₱)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required placeholder="0.00" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all placeholder-[#D1C4D1]">
                    </div>
                    <div>
                        <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Initial Stock</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity') }}" required placeholder="e.g. 50" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all placeholder-[#D1C4D1]">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="bg-[#F06292] text-white text-[14px] font-bold px-8 py-3 rounded-xl hover:bg-[#D81B60] hover:shadow-md transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Save Product
                </button>
            </form>
        </div>

        <!-- Right Side: Tips Panel -->
        <div class="hidden lg:flex w-1/3 p-12 flex-col bg-[#FFF9FA]">
            <div class="w-12 h-12 rounded-2xl bg-[#FCE4EC] flex items-center justify-center mb-6">
                <svg class="w-6 h-6 text-[#F06292]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h4 class="text-[20px] font-bold text-[#4A244A] font-serif-custom mb-3">Inventory Tips</h4>
            <p class="text-[14px] text-[#8D758B] leading-relaxed mb-6">
                Adding accurate SKUs makes it easier for your staff to search for products in the POS system. 
            </p>
            <ul class="space-y-4">
                <li class="flex items-start gap-3 text-[13px] text-[#4A244A]">
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Use a clear naming convention (e.g., Brand + Shade).</span>
                </li>
                <li class="flex items-start gap-3 text-[13px] text-[#4A244A]">
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Set a low stock threshold in the system to get alerts.</span>
                </li>
            </ul>
        </div>

    </div>
</div>
@endsection