<div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 w-full max-w-[480px] px-6 z-50 pointer-events-none">
    <nav class="grid grid-cols-4 items-center p-2 bg-[#234C6A] rounded-[30px] shadow-[0_15px_40px_rgba(35,76,106,0.4)] border border-white/10 pointer-events-auto transition-all duration-300">
        
        <a href="{{ route('home') }}" 
           class="flex flex-col items-center gap-1 py-3 px-2 rounded-[24px] transition-all duration-300 group 
           {{ request()->routeIs('home') || request()->routeIs('boarding-house.show') || request()->routeIs('category.show') || request()->routeIs('city.show') ? 'bg-[#FF9F1C] shadow-lg translate-y-[-2px]' : 'hover:bg-white/5' }}">
            
            <img src="{{ asset('assets/images/icons/global.svg') }}" 
                 class="w-6 h-6 transition-all {{ request()->routeIs('home') || request()->routeIs('boarding-house.show') || request()->routeIs('category.show') || request()->routeIs('city.show') ? 'brightness-0 invert' : 'brightness-0 invert opacity-50 group-hover:opacity-100' }}" 
                 alt="icon">
            
            <span class="text-[10px] font-bold transition-all {{ request()->routeIs('home') || request()->routeIs('boarding-house.show') || request()->routeIs('category.show') || request()->routeIs('city.show') ? 'text-white' : 'text-white/50 group-hover:text-white' }}">
                Discover
            </span>
        </a>

        <a href="{{ route('check-booking') }}" 
           class="flex flex-col items-center gap-1 py-3 px-2 rounded-[24px] transition-all duration-300 group 
           {{ request()->routeIs('check-booking*') ? 'bg-[#FF9F1C] shadow-lg translate-y-[-2px]' : 'hover:bg-white/5' }}">
            
            <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" 
                 class="w-6 h-6 transition-all {{ request()->routeIs('check-booking*') ? 'brightness-0 invert' : 'brightness-0 invert opacity-50 group-hover:opacity-100' }}" 
                 alt="icon">
            
            <span class="text-[10px] font-bold transition-all {{ request()->routeIs('check-booking*') ? 'text-white' : 'text-white/50 group-hover:text-white' }}">
                Orders
            </span>
        </a>

        <a href="{{ route('find-kos') }}" 
           class="flex flex-col items-center gap-1 py-3 px-2 rounded-[24px] transition-all duration-300 group 
           {{ request()->routeIs('find-kos*') ? 'bg-[#FF9F1C] shadow-lg translate-y-[-2px]' : 'hover:bg-white/5' }}">
            
            <img src="{{ asset('assets/images/icons/search-status.svg') }}" 
                 class="w-6 h-6 transition-all {{ request()->routeIs('find-kos*') ? 'brightness-0 invert' : 'brightness-0 invert opacity-50 group-hover:opacity-100' }}" 
                 alt="icon">
            
            <span class="text-[10px] font-bold transition-all {{ request()->routeIs('find-kos*') ? 'text-white' : 'text-white/50 group-hover:text-white' }}">
                Find
            </span>
        </a>

        <a href="#" 
           class="flex flex-col items-center gap-1 py-3 px-2 rounded-[24px] transition-all duration-300 group hover:bg-white/5">
            
            <img src="{{ asset('assets/images/icons/message-question.svg') }}" 
                 class="w-6 h-6 transition-all brightness-0 invert opacity-50 group-hover:opacity-100" 
                 alt="icon">
            
            <span class="text-[10px] font-bold transition-all text-white/50 group-hover:text-white">
                Help
            </span>
        </a>

    </nav>
</div>