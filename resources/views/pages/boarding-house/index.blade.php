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
    
    <header class="relative bg-[#234C6A] px-6 pt-10 pb-24 rounded-b-[60px] shadow-xl overflow-hidden animate-slide-down">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <div class="flex items-center justify-between relative z-10 mb-6">
            <a href="{{ route('find-kos') }}" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md rounded-full border border-white/20 transition hover:bg-white/20 hover:scale-105 active:scale-95">
                <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="w-6 h-6 brightness-0 invert" alt="back">
            </a>
            <p class="text-white font-bold text-base tracking-wide">Search Results</p>
            <div class="w-12"></div>
        </div>

        <div class="relative z-10">
            <h1 class="font-extrabold text-3xl text-white leading-tight">Found {{ $boardingHouses->count() }} Results</h1>
            <p class="text-white/80 text-sm font-medium mt-1">Sesuai kriteria pencarianmu</p>
        </div>
    </header>

    <section id="Result" class="px-6 -mt-10 relative z-10 flex flex-col gap-4">
        
        @forelse($boardingHouses as $index => $boardingHouse)
            <a href="{{ route('boarding-house.show', $boardingHouse->slug) }}" class="block group animate-fade-in-up" style="animation-delay: {{ 0.1 + ($index * 0.1) }}s">
                <div class="flex gap-4 bg-white p-4 rounded-[30px] shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-[#F1F2F6] transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-md">
                    
                    <div class="w-[110px] h-[140px] shrink-0 rounded-[20px] overflow-hidden bg-gray-200">
                        <img src="{{ Storage::url('private/' . $boardingHouse->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $boardingHouse->name }}">
                    </div>

                    <div class="flex flex-col flex-1 justify-center py-1">
                        <h3 class="font-bold text-lg text-[#234C6A] leading-[26px] mb-2 line-clamp-2">{{ $boardingHouse->name }}</h3>
                        
                        <div class="flex items-center gap-2 mb-2">
                            <img src="{{ asset('assets/images/icons/location.svg') }}" class="w-4 h-4 opacity-50" alt="icon">
                            <p class="text-xs text-gray-500 font-medium">{{ $boardingHouse->city->name }}</p>
                        </div>

                        <div class="flex items-center gap-2 mb-4">
                            <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-4 h-4 opacity-50" alt="icon">
                            <p class="text-xs text-gray-500 font-medium">In {{ $boardingHouse->category->name }}</p>
                        </div>

                        <div class="flex items-center justify-between mt-auto border-t border-dashed border-gray-100 pt-2">
                            <p class="font-extrabold text-lg text-[#FF9F1C]">
                                Rp {{ number_format($boardingHouse->price, 0, ',', '.') }}
                                <span class="text-xs font-normal text-gray-400">/bln</span>
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="bg-white p-8 rounded-[30px] text-center shadow-sm mt-4 border border-[#F1F2F6] animate-fade-in-up">
                <div class="w-16 h-16 bg-[#F1F6FA] rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="{{ asset('assets/images/icons/search-status.svg') }}" class="w-8 h-8 opacity-40 grayscale" alt="empty">
                </div>
                <h3 class="text-[#234C6A] font-bold text-lg">Tidak Ditemukan</h3>
                <p class="text-gray-500 text-sm mt-2">Coba ganti kata kunci atau filter pencarian kamu.</p>
                <a href="{{ route('find-kos') }}" class="inline-block mt-5 px-6 py-3 bg-[#234C6A] text-white rounded-full font-bold text-sm shadow-lg hover:bg-[#1A3C55] transition">Cari Lagi</a>
            </div>
        @endforelse

    </section>
</div>
@endsection