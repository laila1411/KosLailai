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
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative pb-32">
    
    <header class="relative bg-[#234C6A] px-6 pt-16 pb-24 rounded-b-[50px]">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-white/80 text-sm font-medium mb-1">Good day,</p>
                <h1 class="text-white text-2xl font-extrabold leading-tight">Explore Cozy Home</h1>
            </div>
            <a href="#" class="w-10 h-10 flex items-center justify-center bg-white/10 backdrop-blur-sm rounded-full border border-white/20 transition hover:bg-white/20">
                <img src="{{ asset('assets/images/icons/notification.svg') }}" class="w-5 h-5 brightness-0 invert" alt="notif"> 
                <div class="absolute top-2 right-3 w-2 h-2 bg-red-500 rounded-full border border-[#234C6A]"></div>
            </a>
        </div>
    </header>

    <div class="px-8 -mt-9 relative z-10">
        <div class="flex items-center bg-[#F8FAFC] px-5 py-3 rounded-full shadow-lg border-2 border-white transition-transform hover:-translate-y-1">
            <img src="{{ asset('assets/images/icons/search-status.svg') }}" class="w-5 h-5 opacity-60" alt="search">
            <input type="text" placeholder="Mau ngekos di mana?" 
                   class="w-full ml-3 bg-transparent border-none outline-none font-semibold text-[#234C6A] placeholder-slate-400 focus:ring-0">
        </div>
    </div>

    <div class="flex justify-between items-center px-6 mt-8 mb-4">
        <h2 class="text-lg font-extrabold text-[#234C6A]">Kategori</h2>
    </div>
    <div class="grid grid-cols-3 gap-4 px-6">
        @foreach($categories as $category)
        <a href="{{ route('category.show', $category->slug) }}" 
           class="flex flex-col items-center bg-[#234C6A] p-4 rounded-3xl shadow-md transition-all hover:-translate-y-1 hover:bg-[#1A3C55]">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-2 overflow-hidden">
                <img src="{{ url('storage/private/' . $category->image) }}" class="w-full h-full object-cover" alt="icon">
            </div>
            <span class="text-[11px] font-bold text-white text-center leading-tight">{{ $category->name }}</span>
        </a>
        @endforeach
    </div>

    <div class="flex justify-between items-center px-6 mt-8 mb-4">
        <h2 class="text-lg font-extrabold text-[#234C6A]">Popular Kost</h2>
        <a href="#" class="text-xs font-bold text-[#FF9F1C]">Lihat Semua</a>
    </div>
    <div class="flex flex-col gap-4 px-6">
        @foreach($popolarBoardingHouses->take(3) as $boarding)
        <a href="{{ route('boarding-house.show', $boarding->slug) }}" 
           class="flex items-center gap-4 bg-[#234C6A] p-3 rounded-[22px] shadow-md transition-all hover:translate-x-1">
            <div class="w-[85px] h-[85px] rounded-2xl overflow-hidden flex-shrink-0 bg-gray-300">
                <img src="{{ url('storage/private/' . $boarding->thumbnail) }}" class="w-full h-full object-cover" alt="thumb">
            </div>
            <div class="flex-1">
                <h3 class="text-[15px] font-bold text-white leading-tight">{{ $boarding->name }}</h3>
                <p class="text-xs text-white/70 mt-1 mb-2">{{ $boarding->city->name }}</p>
                <div class="text-sm font-extrabold text-[#FF9F1C]">Rp {{ number_format($boarding->price, 0, ',', '.') }}</div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="flex justify-between items-center px-6 mt-8 mb-4">
        <h2 class="text-lg font-extrabold text-[#234C6A]">Kota Pilihan</h2>
    </div>
    <div class="flex gap-4 px-6 overflow-x-auto no-scrollbar pb-4">
        @foreach($cities as $city)
        <a href="{{ route('city.show', $city->slug) }}" 
           class="relative flex-shrink-0 w-[130px] h-[170px] rounded-3xl overflow-hidden shadow-lg transition-transform hover:scale-105">
            <img src="{{ url('storage/private/' . $city->image) }}" class="w-full h-full object-cover" alt="city">
            <div class="absolute inset-0 bg-gradient-to-t from-[#234C6A]/90 to-transparent flex items-end p-4">
                <h4 class="text-white text-sm font-bold">{{ $city->name }}</h4>
            </div>
        </a>
        @endforeach
    </div>

    <div class="flex justify-between items-center px-6 mt-4 mb-4">
        <h2 class="text-lg font-extrabold text-[#234C6A]">Rekomendasi Terpopuler</h2>
    </div>
    <div class="flex flex-col gap-6 px-6">
        @foreach($popolarBoardingHouses as $boarding)
        <a href="{{ route('boarding-house.show', $boarding->slug) }}" 
           class="bg-[#234C6A] rounded-[30px] overflow-hidden shadow-lg transition-transform hover:scale-[1.02] block">
            <div class="relative h-[190px]">
                <img src="{{ url('storage/private/' . $boarding->thumbnail) }}" class="w-full h-full object-cover" alt="thumb">
                <div class="absolute bottom-4 left-4 bg-[#FF9F1C] text-[#234C6A] px-4 py-2 rounded-xl text-xs font-extrabold">
                    Rp {{ number_format($boarding->price, 0, ',', '.') }}
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-lg font-bold text-white">{{ $boarding->name }}</h3>
                <p class="text-sm text-white/70 mt-1">{{ $boarding->city->name }}</p>
            </div>
        </a>
        @endforeach
    </div>

</div>

<div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 w-full max-w-[480px] px-5 z-50 pointer-events-none">
    <nav class="grid grid-cols-4 items-center h-fit rounded-[35px] py-4 px-3 bg-[#36668F] shadow-[0_15px_40px_rgba(54,102,143,0.4)] border border-white/20 pointer-events-auto">
        
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 transition-all group {{ request()->routeIs('home') ? 'scale-110 opacity-100' : 'opacity-60 hover:opacity-100' }}">
            <img src="{{ asset('assets/images/icons/global.svg') }}" class="w-6 h-6 brightness-0 invert" alt="icon">
            <span class="font-bold text-[10px] text-white">Discover</span>
        </a>

        <a href="{{ route('check-booking') }}" class="flex flex-col items-center gap-1 transition-all group {{ request()->routeIs('check-booking') ? 'scale-110 opacity-100' : 'opacity-60 hover:opacity-100' }}">
            <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" class="w-6 h-6 brightness-0 invert" alt="icon">
            <span class="font-bold text-[10px] text-white">Orders</span>
        </a>

        <a href="{{ route('find-kos') }}" class="flex flex-col items-center gap-1 transition-all group {{ request()->routeIs('find-kos') ? 'scale-110 opacity-100' : 'opacity-60 hover:opacity-100' }}">
            <img src="{{ asset('assets/images/icons/search-status.svg') }}" class="w-6 h-6 brightness-0 invert" alt="icon">
            <span class="font-bold text-[10px] text-white">Find</span>
        </a>

        <a href="#" class="flex flex-col items-center gap-1 transition-all group {{ request()->routeIs('help') ? 'scale-110 opacity-100' : 'opacity-60 hover:opacity-100' }}">
            <img src="{{ asset('assets/images/icons/message-question.svg') }}" class="w-6 h-6 brightness-0 invert" alt="icon">
            <span class="font-bold text-[10px] text-white">Help</span>
        </a>

    </nav>
</div>

@endsection