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

    /* --- CUSTOM ANIMATIONS --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    @keyframes popIn {
        0% { transform: scale(0); opacity: 0; }
        60% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(1); }
    }
    .animate-pop-in {
        animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-down {
        animation: slideDown 0.6s ease-out forwards;
    }
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative pb-36">
    
    <header class="relative bg-[#234C6A] px-6 pt-10 pb-28 rounded-b-[60px] shadow-xl overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>

        <div class="flex items-center justify-between relative z-10">
            <a href="{{ url()->previous() }}" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md rounded-full border border-white/20 transition hover:bg-white/20 hover:scale-105 active:scale-95">
                <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="w-6 h-6 brightness-0 invert" alt="back">
            </a>
            <p class="text-white font-bold text-base tracking-wide">Choose Room</p>
            <div class="w-12"></div>
        </div>
    </header>

    <form action="{{ route('booking', $boardingHouse->slug) }}" method="POST" class="px-6 -mt-20 relative z-10 flex flex-col gap-8">
        @csrf
        <input type="hidden" name="boarding_house_id" value="{{ $boardingHouse->id }}">

        <div class="bg-white p-5 rounded-[35px] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-white flex gap-5 items-center animate-slide-down">
            <div class="w-[110px] h-[110px] shrink-0 rounded-[25px] overflow-hidden bg-gray-200 shadow-inner">
                <img src="{{ url('storage/private/' . $boardingHouse->thumbnail) }}" class="w-full h-full object-cover" alt="thumb">
            </div>
            <div class="flex flex-col gap-1.5 w-full">
                <div class="inline-flex self-start px-3 py-1 bg-[#F1F6FA] rounded-full">
                    <p class="text-[10px] font-bold text-[#234C6A] uppercase tracking-wider">{{ $boardingHouse->category->name }}</p>
                </div>
                <h1 class="font-extrabold text-2xl text-[#234C6A] leading-tight line-clamp-2">{{ $boardingHouse->name }}</h1>
                <div class="flex items-center gap-2">
                    <img src="{{ asset('assets/images/icons/location.svg') }}" class="w-4 h-4 opacity-40" alt="loc">
                    <p class="text-sm text-gray-500 font-medium">{{ $boardingHouse->city->name }}</p>
                </div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-5 px-1 animate-fade-in-up" style="animation-delay: 0.1s">
                <h2 class="font-extrabold text-xl text-[#234C6A]">Available Rooms</h2>
                <span class="text-sm text-gray-400 font-medium">{{ $boardingHouse->rooms->count() }} Options</span>
            </div>
            
            <div class="flex flex-col gap-6">
                @foreach ($boardingHouse->rooms as $index => $room)
                <label class="relative group cursor-pointer block animate-fade-in-up" style="animation-delay: {{ 0.2 + ($index * 0.1) }}s">
                    <input type="radio" name="room_id" value="{{ $room->id }}" class="peer sr-only" required>
                    
                    <div class="bg-white p-5 rounded-[35px] border-2 border-transparent shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out
                                hover:-translate-y-2 hover:shadow-[0_20px_40px_rgba(0,0,0,0.1)]
                                peer-checked:border-[#FF9F1C] peer-checked:bg-[#FFFCF5] peer-checked:shadow-[0_15px_35px_rgba(255,159,28,0.2)]">
                        
                        <div class="flex flex-col gap-4">
                            <div class="w-full h-[180px] rounded-[25px] bg-gray-100 overflow-hidden relative group-hover:shadow-md transition-shadow">
                                <img src="{{ url('storage/private/' . ($room->roomImages->first()->image ?? '')) }}" 
                                     class="w-full h-full object-cover transition-transform duration-700 ease-in-out group-hover:scale-110" 
                                     alt="room">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-90 transition-opacity duration-300"></div>

                                <div class="absolute bottom-3 left-3 flex gap-2">
                                    <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-3 py-1.5 rounded-xl border border-white/20 shadow-sm">
                                        <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-3.5 h-3.5 brightness-0 invert" alt="icon">
                                        <p class="text-xs font-bold text-white">{{ $room->capacity }} People</p>
                                    </div>
                                    <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-3 py-1.5 rounded-xl border border-white/20 shadow-sm">
                                        <img src="{{ asset('assets/images/icons/3dcube.svg') }}" class="w-3.5 h-3.5 brightness-0 invert" alt="icon">
                                        <p class="text-xs font-bold text-white">{{ $room->square_feet }} m²</p>
                                    </div>
                                </div>

                                <div class="absolute top-3 right-3 w-8 h-8 rounded-full bg-[#FF9F1C] hidden peer-checked:flex items-center justify-center shadow-lg animate-pop-in">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>

                            <div class="flex justify-between items-end px-1">
                                <div>
                                    <h3 class="font-bold text-xl text-[#234C6A] leading-tight mb-1">{{ $room->name }}</h3>
                                    <p class="text-sm text-gray-400 font-medium">Include Wifi • AC • Water Heater</p>
                                </div>
                                
                                <div class="text-right">
                                    <p class="font-extrabold text-xl text-[#FF9F1C] leading-none">
                                        Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                                    </p>
                                    <span class="text-xs font-medium text-gray-400">/bulan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div class="fixed bottom-8 inset-x-0 mx-auto w-full max-w-[480px] px-6 z-50 animate-fade-in-up" style="animation-delay: 0.5s">
            <button type="submit" class="w-full py-4 bg-[#234C6A] hover:bg-[#1A3C55] text-white font-bold text-lg rounded-full shadow-[0_20px_40px_rgba(35,76,106,0.3)] transition-all duration-300 active:scale-95 hover:shadow-[0_25px_50px_rgba(35,76,106,0.5)] flex justify-center items-center gap-3 group">
                Continue Booking
                <img src="{{ asset('assets/images/icons/arrow-right.svg') }}" class="w-5 h-5 brightness-0 invert transition-transform group-hover:translate-x-1" alt="arrow">
            </button>
        </div>

    </form>
</div>
@endsection