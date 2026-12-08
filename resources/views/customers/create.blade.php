@extends('layouts.app')
@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Add New Customer</h1>
        <p class="text-[14px] text-[#8D758B]">Register a new client in the system.</p>
    </div>
    <a href="/customers" class="text-[#8D758B] hover:text-[#F06292] text-[13px] font-bold transition">&larr; Back</a>
</div>

<div class="bg-white p-8 rounded-[20px] shadow-sm border border-[#FCE4EC] max-w-2xl">
    <form action="/customers" method="POST">
        @csrf
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Full Name</label>
            <input type="text" name="name" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Email Address</label>
            <input type="email" name="email" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Phone Number</label>
            <input type="text" name="phone" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>
        <div class="mb-8">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Address</label>
            <input type="text" name="address" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>
        <button type="submit" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-6 py-3 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)]">Save Customer</button>
    </form>
</div>
@endsection