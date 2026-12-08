@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Create New Order</h1>
        <p class="text-[14px] text-[#8D758B]">Select a customer and makeup product to generate a new order.</p>
    </div>
    <a href="/orders" class="bg-white border border-[#FCE4EC] text-[#8D758B] hover:text-[#F06292] px-4 py-2 rounded-xl text-[13px] font-bold transition shadow-sm">&larr; Back to Orders</a>
</div>

@if(session('error'))
    <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6 font-bold text-sm border border-red-200">
        {{ session('error') }}
    </div>
@endif

<div class="bg-white p-8 rounded-[20px] shadow-sm border border-[#FCE4EC] max-w-2xl">
    <form action="/orders" method="POST">
        @csrf
        
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Select Customer</label>
            <select name="customer_id" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] cursor-pointer text-[13px]">
                <option value="">-- Choose a customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Select Makeup Product</label>
            <select name="product_id" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] cursor-pointer text-[13px]">
                <option value="">-- Choose a product --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }} (₱{{ number_format($product->price, 2) }}) - Stock: {{ $product->stock_quantity }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Quantity</label>
            <input type="number" name="quantity" min="1" value="1" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>

        <!-- VAT Notice -->
        <div class="mb-8 p-4 bg-[#FFF3E0] rounded-xl border border-[#FFE0B2] flex items-start">
            <i class="fa-solid fa-circle-info text-[#F57C00] mt-0.5 mr-3"></i>
            <p class="text-[12px] text-[#F57C00] font-medium">Please note that a standard <strong>12% VAT</strong> will be automatically added to the final total upon checkout.</p>
        </div>

        <button type="submit" onclick="this.innerHTML='<div class=\'spinner\' style=\'display:block\'></div> Processing...'; this.classList.add('opacity-75', 'cursor-wait'); this.form.submit();" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-6 py-3 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)] flex items-center justify-center">
            Submit Order
        </button>
    </form>
</div>
@endsection