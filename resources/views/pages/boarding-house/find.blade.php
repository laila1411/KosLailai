@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    html { scroll-behavior: smooth; }
    body { 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        background-color: #F1F6FA; 
        margin: 0; padding: 0;
    }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    /* ANIMATIONS */
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-down { animation: slideDown 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative pb-32">
    
    <header class="relative bg-[#234C6A] px-6 pt-16 pb-32 rounded-b-[60px] shadow-xl overflow-hidden animate-slide-down">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <div class="relative z-10 text-center">
            <h1 class="font-extrabold text-3xl text-white leading-tight mb-2">Find Your<br>Dream Kos</h1>
            <p class="text-white/80 text-sm font-medium">Temukan kos impian sesuai kebutuhanmu</p>
        </div>
    </header>

    <div class="px-6 -mt-20 relative z-10 animate-fade-in-up" style="animation-delay: 0.1s">
        <form action="{{ route('find-kos.result') }}" method="GET" 
              class="flex flex-col rounded-[30px] p-6 gap-6 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-white">
            
            <div class="flex flex-col gap-5">
                
                <div class="flex flex-col gap-2">
                    <label class="text-[11px] font-bold text-[#234C6A] uppercase tracking-wider">Name</label>
                    <div class="flex items-center w-full rounded-full px-5 py-3.5 bg-white border border-[#F1F2F6] focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm">
                        <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" class="w-5 h-5 opacity-40 mr-3" alt="icon">
                        <input type="text" name="search" 
                               class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" 
                               placeholder="Type kos name...">
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-[11px] font-bold text-[#234C6A] uppercase tracking-wider">Choose City</label>
                    <div class="relative w-full">
                        <div class="absolute left-5 top-1/2 transform -translate-y-1/2 pointer-events-none z-10">
                            <img src="{{ asset('assets/images/icons/location.svg') }}" class="w-5 h-5 opacity-40" alt="icon">
                        </div>

                        <select name="city" 
                                class="w-full appearance-none rounded-full py-3.5 pl-12 pr-12 bg-white border border-[#F1F2F6] font-bold text-[#234C6A] text-sm shadow-sm cursor-pointer focus:outline-none focus:border-[#234C6A] focus:ring-1 focus:ring-[#234C6A] transition-all placeholder-gray-300">
                            <option value="" class="text-gray-400" selected disabled>Select City</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->slug }}" class="text-[#234C6A] font-medium py-2">{{ $city->name }}</option>                                
                            @endforeach
                        </select>

                        <div class="absolute right-5 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <img src="{{ asset('assets/images/icons/arrow-down.svg') }}" class="w-5 h-5 opacity-60" alt="arrow">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-[11px] font-bold text-[#234C6A] uppercase tracking-wider">Choose Category</label>
                    <div class="relative w-full">
                        <div class="absolute left-5 top-1/2 transform -translate-y-1/2 pointer-events-none z-10">
                            <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-5 h-5 opacity-40" alt="icon">
                        </div>

                        <select name="category" 
                                class="w-full appearance-none rounded-full py-3.5 pl-12 pr-12 bg-white border border-[#F1F2F6] font-bold text-[#234C6A] text-sm shadow-sm cursor-pointer focus:outline-none focus:border-[#234C6A] focus:ring-1 focus:ring-[#234C6A] transition-all placeholder-gray-300">
                            <option value="" class="text-gray-400" selected disabled>Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" class="text-[#234C6A] font-medium">{{ $category->name }}</option>                                
                            @endforeach
                        </select>

                        <div class="absolute right-5 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <img src="{{ asset('assets/images/icons/arrow-down.svg') }}" class="w-5 h-5 opacity-60" alt="arrow">
                        </div>
                    </div>
                </div>

                <button type="submit" 
                        class="mt-4 w-full rounded-full py-4 bg-[#FF9F1C] hover:bg-[#FFB045] font-extrabold text-[#234C6A] transition-all shadow-lg hover:shadow-xl active:scale-95 flex items-center justify-center gap-2">
                    Explore Now
                    <img src="{{ asset('assets/images/icons/search-status.svg') }}" class="w-5 h-5 brightness-0 invert" alt="search">
                </button>

            </div>
        </form>
    </div>

    @include('includes.navigation')

</div>
@endsection