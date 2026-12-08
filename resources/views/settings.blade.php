@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Account Settings</h1>
        <p class="text-[14px] text-[#8D758B]">Update your personal information and security credentials.</p>
    </div>
</div>

<!-- Full width white box -->
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden w-full">
    <div class="flex flex-col lg:flex-row">
        
        <!-- Main Form Area (Left Side) -->
        <div class="p-8 lg:p-12 w-full lg:w-2/3 lg:border-r border-[#FCE4EC]">
            
            @if(session('success'))
                <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Container constrained to max-w-2xl for readability -->
            <form action="/settings" method="POST" class="max-w-2xl">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all">
                </div>

                <div class="mb-6">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all">
                </div>

                <div class="mb-6">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2">Current Role</label>
                    <input type="text" value="{{ ucfirst(auth()->user()->role) }}" disabled class="w-full bg-[#F8F9FA] border border-gray-200 text-gray-500 text-[14px] rounded-xl px-4 py-3 outline-none cursor-not-allowed">
                </div>

                <div class="mb-8">
                    <label class="block text-[13px] font-bold text-[#4A244A] mb-2 flex justify-between items-end">
                        <span>New Password</span>
                        <span class="text-[11px] text-[#8D758B] font-normal">(Leave blank to keep current)</span>
                    </label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] text-[14px] rounded-xl px-4 py-3 outline-none focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all">
                </div>

                <button type="submit" class="bg-[#F06292] text-white text-[13px] font-bold px-8 py-3 rounded-xl hover:bg-[#D81B60] hover:shadow-md transition-all">
                    Save Changes
                </button>
            </form>
        </div>

        <!-- Right Side Info Panel (Fills the empty space beautifully) -->
        <div class="hidden lg:flex w-1/3 p-12 flex-col justify-center bg-[#FFF9FA]">
            <div class="w-12 h-12 rounded-2xl bg-[#FCE4EC] flex items-center justify-center mb-6">
                <svg class="w-6 h-6 text-[#F06292]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h4 class="text-[20px] font-bold text-[#4A244A] font-serif-custom mb-3">Account Security</h4>
            <p class="text-[14px] text-[#8D758B] leading-relaxed mb-6">
                Ensure your account stays protected. Choose a strong password that you do not use for other websites. 
            </p>
            <div class="space-y-3">
                <div class="flex items-center gap-3 text-[13px] text-[#4A244A] font-medium">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Minimum 8 characters
                </div>
                <div class="flex items-center gap-3 text-[13px] text-[#4A244A] font-medium">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Mix of letters and numbers
                </div>
            </div>
        </div>

    </div>
</div>
@endsection