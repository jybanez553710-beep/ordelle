@extends('layouts.app')

@section('content')
<!-- Dashboard Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">{{ strtoupper($currentDate) }}</p>
        
        @php
            $firstName = explode(' ', trim(auth()->user()->name))[0];
        @endphp
        
        <h1 class="text-[38px] font-bold text-[#4A244A] font-serif-custom mb-1 leading-tight">{{ $greeting }}, {{ $firstName }}!</h1>
        <p class="text-[14px] text-[#8D758B] mt-1">Here’s what’s blooming in your business today.</p>
        <p class="text-[14px] text-[#8D758B] mt-1">Top Customer: <span class="font-bold text-[#F06292]">{{ $topCustomer }}</span></p>
    </div>
</div>

<!-- Summary Metrics Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <!-- Card 1: Total Sales -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col justify-between h-[120px]">
        <div class="flex justify-between items-start">
            <div class="w-8 h-8 bg-[#FCE4EC] text-[#F06292] rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-arrow-trend-up text-[12px]"></i>
            </div>
            <svg class="w-[50px] h-[24px] text-[#F06292]" viewBox="0 0 50 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M0,20 L8,20 L16,12 L28,18 L36,8 L50,12" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] font-bold text-[#8D758B] uppercase tracking-wider mb-0.5">Total Sales</p>
            <div class="flex items-baseline space-x-2">
                <h3 class="text-[24px] font-bold text-[#4A244A] font-serif-custom">₱{{ number_format($totalSales, 2) }}</h3>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Orders -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col justify-between h-[120px]">
        <div class="flex justify-between items-start">
            <div class="w-8 h-8 bg-[#FCE4EC] text-[#E1BEE7] rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-bag-shopping text-[12px]"></i>
            </div>
            <svg class="w-[50px] h-[24px] text-[#E1BEE7]" viewBox="0 0 50 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M0,20 L12,18 L24,20 L36,12 L50,8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] font-bold text-[#8D758B] uppercase tracking-wider mb-0.5">Total Orders</p>
            <div class="flex items-baseline space-x-2">
                <h3 class="text-[24px] font-bold text-[#4A244A] font-serif-custom">{{ $totalOrders }}</h3>
            </div>
        </div>
    </div>

    <!-- Card 3: Customers -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col justify-between h-[120px]">
        <div class="flex justify-between items-start">
            <div class="w-8 h-8 bg-[#FCE4EC] text-[#81C784] rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-user-group text-[12px]"></i>
            </div>
            <svg class="w-[50px] h-[24px] text-[#81C784]" viewBox="0 0 50 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M0,16 L12,20 L24,12 L36,16 L50,8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] font-bold text-[#8D758B] uppercase tracking-wider mb-0.5">Customers</p>
            <div class="flex items-baseline space-x-2">
                <h3 class="text-[24px] font-bold text-[#4A244A] font-serif-custom">{{ $totalCustomers }}</h3>
            </div>
        </div>
    </div>

    <!-- Card 4: Low Stock -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col justify-between h-[120px]">
        <div class="flex justify-between items-start">
            <div class="w-8 h-8 bg-[#FCE4EC] text-[#FFB74D] rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-layer-group text-[12px]"></i>
            </div>
            <svg class="w-[50px] h-[24px] text-[#FFB74D]" viewBox="0 0 50 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M0,12 L12,8 L24,20 L36,12 L50,16" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <p class="text-[10px] font-bold text-[#8D758B] uppercase tracking-wider mb-0.5">Low Stock</p>
            <div class="flex items-baseline space-x-2">
                <h3 class="text-[24px] font-bold text-[#4A244A] font-serif-custom">{{ $lowStock }}</h3>
                <span class="text-[10px] font-bold text-[#FFB74D]">items</span>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Sales Overview (2/3 Width) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="text-[18px] font-bold text-[#4A244A] font-serif-custom">Sales Overview</h3>
                <p class="text-[12px] text-[#8D758B] mt-1">Revenue performance ({{ $filter == 'year' ? 'Current Year' : 'Current Month' }})</p>
            </div>
            
            <!-- Beautiful Custom Dropdown (No blue highlight) -->
            <div class="relative inline-block text-left">
                <select onchange="window.location.href='/dashboard?filter=' + this.value" class="appearance-none bg-white border border-[#FCE4EC] text-[#4A244A] text-[12px] font-bold rounded-lg pl-4 pr-10 py-2 outline-none focus:outline-none focus:ring-0 hover:bg-[#FFF5F8] transition cursor-pointer">
                    <option value="year" {{ $filter == 'year' ? 'selected' : '' }}>Current Year</option>
                    <option value="month" {{ $filter == 'month' ? 'selected' : '' }}>Current Month</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-[#F06292]">
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </div>
            </div>
        </div>
        
        <div class="relative w-full flex-1 min-h-[220px]">
            @php
                $count = count($chartData);
                $maxSales = max($chartData);
                
                // Create a clean, rounded max label for the Y-axis
                if ($maxSales == 0) {
                    $maxLabel = 5000;
                } else {
                    $magnitude = pow(10, floor(log10($maxSales)));
                    $maxLabel = ceil($maxSales / $magnitude) * $magnitude;
                }

                $linePoints = [];
                $fillPoints = ["0,100"];
                for ($i = 0; $i < $count; $i++) {
                    $x = ($i / max(1, $count - 1)) * 100;
                    // If value is 0, pin to the bottom line (y=90). Otherwise, scale it.
                    $y = $chartData[$i] > 0 ? 90 - (($chartData[$i] / $maxLabel) * 80) : 90;
                    $linePoints[] = "{$x},{$y}";
                    $fillPoints[] = "{$x},{$y}";
                }
                $fillPoints[] = "100,100";
                $linePath = implode(" L", $linePoints);
                $fillPath = implode(" L", $fillPoints);
            @endphp

            <div class="absolute left-0 top-0 h-full flex flex-col justify-between text-[10px] text-[#8D758B] font-medium pb-6">
                <span>₱{{ number_format($maxLabel/1000, 0) }}k</span>
                <span>₱{{ number_format(($maxLabel * 0.75)/1000, 0) }}k</span>
                <span>₱{{ number_format(($maxLabel * 0.5)/1000, 0) }}k</span>
                <span>₱{{ number_format(($maxLabel * 0.25)/1000, 0) }}k</span>
                <span>₱0</span>
            </div>
            
            <div class="ml-10 h-full relative">
                <!-- Horizontal Grid Lines -->
                <div class="absolute inset-0 flex flex-col justify-between pb-6">
                    <div class="border-b border-[#FCE4EC] w-full border-dashed"></div>
                    <div class="border-b border-[#FCE4EC] w-full border-dashed"></div>
                    <div class="border-b border-[#FCE4EC] w-full border-dashed"></div>
                    <div class="border-b border-[#FCE4EC] w-full border-dashed"></div>
                    <div class="border-b border-[#FCE4EC] w-full"></div>
                </div>
                
                <!-- Chart SVG -->
                <svg class="absolute inset-0 w-full h-full pb-6 overflow-visible" preserveAspectRatio="none" viewBox="0 0 100 100">
                    <defs>
                        <linearGradient id="gradientFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#F06292" stop-opacity="0.2"/>
                            <stop offset="100%" stop-color="#F06292" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <!-- Area Fill -->
                    <path d="M{{ $fillPath }} Z" fill="url(#gradientFill)" />
                    <!-- The Line -->
                    <path d="M{{ $linePath }}" fill="none" stroke="#F06292" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linejoin="round"/>
                    
                    <!-- Data Dots (Only show dots if there's actual data) -->
                    @if(max($chartData) > 0)
                        @foreach($linePoints as $point)
                            @php 
                                $coords = explode(',', $point); 
                                $isZero = $chartData[$loop->index] == 0;
                            @endphp
                            @if(!$isZero)
                                <circle cx="{{ $coords[0] }}" cy="{{ $coords[1] }}" r="1.5" fill="white" stroke="#F06292" stroke-width="1.5" vector-effect="non-scaling-stroke"/>
                            @endif
                        @endforeach
                    @endif
                </svg>
                
                <!-- X-Axis Labels -->
                <div class="absolute bottom-0 left-0 w-full flex justify-between text-[10px] text-[#8D758B] font-medium pt-2">
                    @foreach($chartLabels as $label)
                        <span>{{ $label }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Order Status (1/3 Width) -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col justify-between">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-[18px] font-bold text-[#4A244A] font-serif-custom">Order Status</h3>
                <p class="text-[12px] text-[#8D758B] mt-1">Current Year</p>
            </div>
            <i class="fa-solid fa-ellipsis text-[#8D758B] cursor-pointer mt-1"></i>
        </div>
        
        <div class="flex-1 flex justify-center items-center py-4 relative">
            @php
                // Calculate dynamic SVG stroke-dasharray offsets
                $deliveredPct = $statusPercentages['delivered'] ?? 0;
                $processingPct = $statusPercentages['processing'] ?? 0;
                $pendingPct = $statusPercentages['pending'] ?? 0;
                $cancelledPct = $statusPercentages['cancelled'] ?? 0;

                // The total circumference of the circle with r=15.915 is approx 100
                $deliveredDash = $deliveredPct;
                $processingDash = $processingPct;
                $pendingDash = $pendingPct;
                $cancelledDash = $cancelledPct;

                // Calculate offsets (each ring starts where the previous ended)
                $processingOffset = -$deliveredDash;
                $pendingOffset = -($deliveredDash + $processingDash);
                $cancelledOffset = -($deliveredDash + $processingDash + $pendingDash);
            @endphp

            <svg viewBox="0 0 36 36" class="w-[160px] h-[160px] transform -rotate-90">
                <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#FCE4EC" stroke-width="4"></circle>
                
                <!-- Delivered (Pink) -->
                <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#F06292" stroke-width="4" stroke-dasharray="{{ $deliveredDash }} {{ 100 - $deliveredDash }}" stroke-dashoffset="0"></circle>
                
                <!-- Processing (Purple) -->
                <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#E1BEE7" stroke-width="4" stroke-dasharray="{{ $processingDash }} {{ 100 - $processingDash }}" stroke-dashoffset="{{ $processingOffset }}"></circle>
                
                <!-- Pending (Orange) -->
                <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#FFB74D" stroke-width="4" stroke-dasharray="{{ $pendingDash }} {{ 100 - $pendingDash }}" stroke-dashoffset="{{ $pendingOffset }}"></circle>
                
                <!-- Cancelled (Red) -->
                <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#E57373" stroke-width="4" stroke-dasharray="{{ $cancelledDash }} {{ 100 - $cancelledDash }}" stroke-dashoffset="{{ $cancelledOffset }}"></circle>
            </svg>
            
            <div class="absolute inset-0 flex flex-col items-center justify-center pt-1">
                <span class="text-[24px] font-bold text-[#4A244A] font-serif-custom leading-tight">{{ $totalOrders }}</span>
                <span class="text-[10px] text-[#8D758B] font-medium">Total orders</span>
            </div>
        </div>

        <!-- Dynamic Legend Labels -->
        <div class="grid grid-cols-2 gap-y-3 gap-x-2 text-[11px] font-bold text-[#8D758B]">
            <div class="flex items-center"><span class="w-2 h-2 rounded-full bg-[#F06292] mr-1.5"></span> Delivered <span class="ml-auto text-[#4A244A]">{{ $deliveredPct }}%</span></div>
            <div class="flex items-center"><span class="w-2 h-2 rounded-full bg-[#E1BEE7] mr-1.5"></span> Processing <span class="ml-auto text-[#4A244A]">{{ $processingPct }}%</span></div>
            <div class="flex items-center"><span class="w-2 h-2 rounded-full bg-[#FFB74D] mr-1.5"></span> Pending <span class="ml-auto text-[#4A244A]">{{ $pendingPct }}%</span></div>
            <div class="flex items-center"><span class="w-2 h-2 rounded-full bg-[#E57373] mr-1.5"></span> Cancelled <span class="ml-auto text-[#4A244A]">{{ $cancelledPct }}%</span></div>
        </div>
    </div>
</div>
@endsection