<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Ordelle</title>
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#4A244A',
                            pink: '#F06292',
                            light: '#FCE4EC',
                            bg: '#FFF5F8'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #FCE4EC; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #F06292; }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float { animation: float 8s ease-in-out infinite; }
        .animate-float-delayed { animation: float 10s ease-in-out infinite reverse; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-white h-screen overflow-hidden">

    <div class="flex h-full w-full">
        
        <!-- LEFT SIDE: Brand & Makeup Aesthetic (55% Width) -->
        <div class="hidden lg:flex lg:w-[55%] relative flex-col p-14 overflow-hidden bg-[#FFF5F8]">
            
            <!-- Abstract Decorative Background Elements -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute -top-[10%] -left-[10%] w-[80%] h-[80%] rounded-full bg-gradient-to-br from-[#FCE4EC] to-transparent blur-3xl opacity-70"></div>
                <div class="absolute bottom-[0%] -right-[10%] w-[70%] h-[70%] rounded-full bg-gradient-to-tl from-[#F06292] to-transparent blur-3xl opacity-15"></div>
                <div class="absolute top-[20%] right-[10%] w-32 h-32 bg-gradient-to-br from-[#FFD1DC] to-[#F8BBD0] rounded-full mix-blend-multiply filter blur-xl opacity-60 animate-float"></div>
                <div class="absolute bottom-[30%] left-[5%] w-48 h-48 bg-gradient-to-tr from-[#FCE4EC] to-[#F48FB1] rounded-full mix-blend-multiply filter blur-2xl opacity-40 animate-float-delayed"></div>
            </div>

            <!-- Top Logo -->
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-11 h-11 bg-[#F06292] rounded-xl flex items-center justify-center shadow-lg shadow-pink-300/50 mr-3">
                        <i class="fa-solid fa-arrow-trend-up text-white text-lg"></i>
                    </div>
                    <span class="text-3xl font-serif font-bold text-brand-dark tracking-wide">Ordelle</span>
                    <span class="ml-3 px-2.5 py-1 bg-white text-[#F06292] text-[10px] font-bold rounded-md uppercase tracking-widest shadow-sm border border-[#FCE4EC]">POS</span>
                </div>
                <span class="text-[10px] font-bold text-brand-dark/40 uppercase tracking-widest">Makeup Retail Management</span>
            </div>

            <!-- Middle Content (Perfectly Centered) -->
            <div class="relative z-10 flex-1 flex flex-col justify-center items-center text-center w-full max-w-xl mx-auto">
                
                <!-- Label -->
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-8 h-[2px] bg-[#F06292]"></span>
                    <p class="text-[12px] font-bold text-[#F06292] tracking-[0.2em] uppercase">Beauty & Business</p>
                    <span class="w-8 h-[2px] bg-[#F06292]"></span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-[60px] font-serif font-bold text-brand-dark leading-[1.05] mb-8">
                    Elevate your <br> cosmetics <br> enterprise.
                </h1>

                <!-- Paragraph -->
                <p class="text-[16px] text-brand-dark/70 leading-relaxed max-w-md mx-auto">
                    Manage your foundations, lipsticks, and skincare inventory with absolute precision. Seamlessly track orders, monitor stock levels, and watch your retail beauty business flourish in one elegant dashboard.
                </p>
            </div>

            <!-- Bottom Quote (Aligned to bottom left) -->
            <div class="relative z-10 mt-auto">
                <p class="text-[15px] italic text-brand-dark/60 font-serif flex items-center gap-4">
                    <i class="fa-solid fa-quote-left text-[#F06292]/30 text-2xl"></i>
                    "Precision in every order, radiance in every sale."
                </p>
            </div>
        </div>

        <!-- RIGHT SIDE: Login Form (45% Width) -->
        <div class="w-full lg:w-[45%] flex flex-col justify-center items-center p-8 sm:p-12 lg:p-16 bg-white relative overflow-y-auto">
            
            <!-- Form Container -->
            <div class="w-full max-w-[400px]">
                
                <!-- Header -->
                <div class="mb-10">
                    <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-3">Welcome Back</p>
                    <h2 class="text-[34px] font-serif font-bold text-brand-dark mb-4 whitespace-nowrap">Sign in to your workspace</h2>
                    <p class="text-[14px] text-gray-500">Enter your staff credentials to manage your beauty inventory.</p>
                </div>

                <!-- Errors -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg text-sm animate-pulse">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-5">
                        <label for="email" class="block text-[12px] font-bold text-brand-dark mb-2 uppercase tracking-wide">Email address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#F06292] transition-colors">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus
                                   placeholder="staff@ordelle.com"
                                   class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all text-[14px] text-brand-dark placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <label for="password" class="block text-[12px] font-bold text-brand-dark mb-2 uppercase tracking-wide">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#F06292] transition-colors">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <input id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   placeholder="••••••••"
                                   class="w-full pl-11 pr-12 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:border-[#F06292] focus:ring-2 focus:ring-[#F06292]/20 transition-all text-[14px] text-brand-dark placeholder-gray-400">
                            
                            <!-- Eye Icon -->
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#F06292] transition-colors focus:outline-none">
                                <i class="fa-regular fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-8">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-[#F06292] border-gray-300 rounded focus:ring-[#F06292] cursor-pointer">
                            <span class="ml-2 text-[13px] text-gray-500 group-hover:text-brand-dark transition-colors">Remember me</span>
                        </label>
                        <a href="#" class="text-[13px] font-bold text-[#F06292] hover:text-[#D81B60] transition-colors">Forgot password?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-[#4A244A] hover:bg-[#381b38] text-white font-bold py-4 px-4 rounded-xl transition-all duration-300 shadow-xl shadow-brand-dark/20 flex justify-center items-center group">
                        Sign in
                        <i class="fa-solid fa-arrow-right ml-3 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative flex items-center py-8">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="flex-shrink-0 mx-4 text-[12px] text-gray-400 font-medium">New to Ordelle?</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <!-- Request Access -->
                <a href="#" class="w-full flex justify-center items-center py-3.5 px-4 border border-gray-200 rounded-xl text-[14px] font-bold text-brand-dark hover:bg-gray-50 hover:border-gray-300 transition-all">
                    Request workspace access
                </a>

                <!-- Footer -->
                <div class="mt-12 text-center">
                    <p class="text-[11px] text-gray-400 flex items-center justify-center gap-2 mb-4">
                        <i class="fa-solid fa-shield-check text-green-500"></i> Protected with secure 256-bit encryption
                    </p>
                    <div class="flex justify-center gap-6 text-[11px] text-gray-400 font-medium">
                        <span>&copy; {{ date('Y') }} Ordelle Retail.</span>
                        <a href="#" class="hover:text-brand-dark transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-brand-dark transition-colors">Support</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Script for Password Toggle -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>