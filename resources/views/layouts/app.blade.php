<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordelle - Sales & Order Management</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #FFF5F8; }
        .font-serif-custom { font-family: 'Playfair Display', serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; margin: 10px 0; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #9CA3AF; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #6B7280; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeInUp 0.4s ease-out forwards; }
        .spinner {
            border: 2px solid rgba(255,255,255,0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            animation: spin 1s linear infinite;
            display: none;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-[#4A244A]">

    <!-- Left Sidebar -->
    <aside class="w-[240px] bg-white border-r border-[#FCE4EC] flex flex-col h-full z-20">
        
        <!-- Logo -->
        <div class="h-[88px] flex items-center px-6 shrink-0">
            <div class="w-[38px] h-[38px] bg-[#F06292] rounded-xl flex items-center justify-center text-white mr-3 shadow-[0_4px_12px_rgba(240,98,146,0.3)]">
                <i class="fa-solid fa-arrow-trend-up text-[15px]"></i>
            </div>
            <h1 class="text-[24px] font-bold text-[#4A244A] font-serif-custom tracking-tight">Ordelle</h1>
            <span class="ml-2 px-1.5 py-0.5 bg-[#FCE4EC] text-[#F06292] text-[8px] font-bold rounded tracking-widest uppercase">OPS</span>
        </div>

        <!-- Navigation -->
        <div class="flex-1 overflow-y-auto custom-scrollbar pl-4 pr-3 mt-2 pb-6">
            <p class="text-[11px] font-bold text-[#9CA3AF] tracking-[0.15em] uppercase mb-4 px-3 mt-2">Main Menu</p>
            
            <nav class="space-y-1.5">
                @if(auth()->user()->role === 'admin')
                    <a href="/dashboard" class="flex items-center px-4 py-2.5 {{ request()->is('dashboard') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-bold transition text-[13px]">
                        <i class="fa-solid fa-table-cells-large w-8 text-center text-[16px]"></i> Dashboard
                    </a>
                    <a href="/sales" class="flex items-center px-4 py-2.5 {{ request()->is('sales*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                        <i class="fa-solid fa-chart-line w-8 text-center text-[16px]"></i> Sales
                    </a>
                @endif

                <a href="/products" class="flex items-center px-4 py-2.5 {{ request()->is('products*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                    <i class="fa-solid fa-cube w-8 text-center text-[16px]"></i> Products
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="/inventory" class="flex items-center px-4 py-2.5 {{ request()->is('inventory*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                        <i class="fa-solid fa-layer-group w-8 text-center text-[16px]"></i> Inventory
                    </a>
                    <a href="/reports" class="flex items-center px-4 py-2.5 {{ request()->is('reports*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                        <i class="fa-solid fa-chart-pie w-8 text-center text-[16px]"></i> Reports
                    </a>
                @endif

                <!-- REMOVED POS LINK HERE -->

                <a href="/orders" class="flex items-center px-4 py-2.5 {{ request()->is('orders*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                    <i class="fa-solid fa-bag-shopping w-8 text-center text-[16px]"></i> Orders
                </a>
                <a href="/customers" class="flex items-center px-4 py-2.5 {{ request()->is('customers*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                    <i class="fa-solid fa-user-group w-8 text-center text-[16px]"></i> Customers
                </a>
                <a href="/payments" class="flex items-center px-4 py-2.5 {{ request()->is('payments*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                    <i class="fa-regular fa-credit-card w-8 text-center text-[16px]"></i> Payments
                </a>
                <a href="/returns" class="flex items-center px-4 py-2.5 {{ request()->is('returns*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                    <i class="fa-solid fa-reply w-8 text-center text-[16px]"></i> Returns
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="/users" class="flex items-center px-4 py-2.5 {{ request()->is('users*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                        <i class="fa-solid fa-shield-halved w-8 text-center text-[16px]"></i> Staff Accounts
                    </a>
                @endif

                <a href="/settings" class="flex items-center px-4 py-2.5 {{ request()->is('settings*') ? 'bg-[#FFF0F5] text-[#F06292]' : 'text-[#7A5B7A] hover:bg-[#FFF5F8] hover:text-[#4A244A]' }} rounded-[12px] font-medium transition text-[13px]">
                    <i class="fa-solid fa-gear w-8 text-center text-[16px]"></i> Settings
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="h-[80px] bg-white/80 backdrop-blur-md border-b border-[#FCE4EC] flex items-center justify-end px-8 z-20 sticky top-0 shrink-0">
            <div class="flex items-center space-x-5">
                
                <div class="relative">
                    <button onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')" class="w-[38px] h-[38px] bg-white rounded-xl flex items-center justify-center text-[#8D758B] hover:bg-[#FFF5F8] transition border border-[#FCE4EC] shadow-sm relative focus:outline-none">
                        <i class="fa-regular fa-bell text-[15px]"></i>
                        @if(isset($unreadCount) && $unreadCount > 0)
                            <span class="absolute top-2 right-2 w-2 h-2 bg-[#F06292] rounded-full border border-white"></span>
                        @endif
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-[#FCE4EC] z-50 overflow-hidden">
                        <div class="p-4 border-b border-[#FCE4EC] flex justify-between items-center bg-[#FFF5F8]">
                            <h4 class="text-[13px] font-bold text-[#4A244A]">Notifications</h4>
                            @if(isset($unreadCount) && $unreadCount > 0)
                                <form action="/notifications/read" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[10px] font-bold text-[#F06292] hover:underline">Mark all as read</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-64 overflow-y-auto custom-scrollbar">
                            @forelse($notifications ?? [] as $notif)
                                <div class="p-4 border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition {{ $notif->is_read ? 'opacity-60' : '' }}">
                                    <p class="text-[12px] font-bold {{ str_contains($notif->title, 'Low Stock') ? 'text-red-500' : 'text-[#4A244A]' }}">
                                        {{ $notif->title }}
                                    </p>
                                    <p class="text-[11px] text-[#8D758B] mt-1">{{ $notif->message }}</p>
                                    <p class="text-[9px] text-[#F06292] mt-1 font-bold">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="p-6 text-center text-[12px] text-[#8D758B]">
                                    No new notifications
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center pl-4">
                    <div class="w-8 h-8 bg-[#FCE4EC] text-[#F06292] rounded-full flex items-center justify-center font-bold text-[11px] mr-3">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="mr-4">
                        <p class="text-[13px] font-bold text-[#4A244A] leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-[#8D758B]">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="text-[13px] text-[#8D758B] hover:text-[#F06292] font-medium transition">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 relative" onclick="document.getElementById('notif-dropdown').classList.add('hidden')">
            <div class="max-w-[1400px] mx-auto w-full animate-fade-in">
                @yield('content')
            </div>
        </div>
    </main>

</body>
</html>