@if ($paginator->hasPages())
    <div class="p-4 border-t border-[#FCE4EC] flex justify-between items-center bg-white">
        <p class="text-[11px] text-[#8D758B] font-bold">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results
        </p>
        
        <div class="flex space-x-1">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-[#FCE4EC] text-gray-300 text-[10px]">
                    <i class="fa-solid fa-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-[#FCE4EC] text-[#8D758B] hover:bg-[#FFF5F8] text-[10px] transition">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="w-8 h-8 flex items-center justify-center text-[#8D758B] text-[11px]">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#F06292] text-white font-bold text-[11px] shadow-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-[#FCE4EC] text-[#8D758B] hover:bg-[#FFF5F8] font-bold text-[11px] transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-[#FCE4EC] text-[#8D758B] hover:bg-[#FFF5F8] text-[10px] transition">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            @else
                <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-[#FCE4EC] text-gray-300 text-[10px]">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>
            @endif
        </div>
    </div>
@endif