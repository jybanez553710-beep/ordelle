@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Edit Product</h1>
        <p class="text-[14px] text-[#8D758B]">Update the details for {{ $product->name }}.</p>
    </div>
    <a href="/products" class="text-[#8D758B] hover:text-[#F06292] text-[13px] font-bold transition">&larr; Back</a>
</div>

<div class="bg-white p-8 rounded-[20px] shadow-sm border border-[#FCE4EC] max-w-2xl">
    <form action="/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Product Name</label>
            <input type="text" name="name" value="{{ $product->name }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Category</label>
            <select name="category_id" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] cursor-pointer text-[13px]">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">SKU (Unique ID)</label>
            <input type="text" name="sku" value="{{ $product->sku }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>
        <div class="mb-6 grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Price (₱)</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
            </div>
            <div>
                <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Stock Quantity</label>
                <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
            </div>
        </div>
        <button type="submit" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-6 py-3 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)]">Update Product</button>
    </form>
</div>
@endsection