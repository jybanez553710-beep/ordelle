@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Add New Staff Account</h1>
        <p class="text-[14px] text-[#8D758B]">Create a new login for a cashier or clerk.</p>
    </div>
    <a href="/users" class="bg-white border border-[#FCE4EC] text-[#8D758B] hover:text-[#F06292] px-4 py-2 rounded-xl text-[13px] font-bold transition shadow-sm">&larr; Back to Users</a>
</div>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6 font-bold text-sm border border-red-200">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white p-8 rounded-[20px] shadow-sm border border-[#FCE4EC] max-w-2xl">
    <form action="/users" method="POST">
        @csrf
        
        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>

        <div class="mb-6">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
        </div>

        <div class="mb-8">
            <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Temporary Password</label>
            <input type="text" name="password" required minlength="6" placeholder="e.g. password123" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px]">
            <p class="text-[11px] text-[#8D758B] mt-2">Must be at least 6 characters.</p>
        </div>

        <button type="submit" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-6 py-3 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)] flex items-center">
            <i class="fa-solid fa-user-plus mr-2"></i> Create Staff Account
        </button>
    </form>
</div>
@endsection