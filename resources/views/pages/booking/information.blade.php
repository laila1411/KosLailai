@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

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
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-down { animation: slideDown 0.6s ease-out forwards; }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }

    /* DATE PICKER STYLING */
    .card-date {
        background: white;
        border: 1px solid #F1F2F6;
        border-radius: 18px;
        padding: 12px 10px;
        text-align: center;
        transition: all 0.3s;
        cursor: pointer;
        min-width: 85px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .card-date:hover { border-color: #234C6A; transform: translateY(-2px); }
    /* Class Active (Ditambahkan via JS nantinya) */
    .card-date.active {
        background: #234C6A;
        color: white;
        border-color: #234C6A;
        box-shadow: 0 8px 20px rgba(35, 76, 106, 0.25);
    }
    .card-date.active span { color: white !important; }
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative">
    
    <header class="relative bg-[#234C6A] px-6 pt-10 pb-32 rounded-b-[60px] shadow-xl overflow-hidden animate-slide-down">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <div class="flex items-center justify-between relative z-10">
            <a href="{{ url()->previous() }}" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md rounded-full border border-white/20 transition hover:bg-white/20 hover:scale-105 active:scale-95">
                <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="w-6 h-6 brightness-0 invert" alt="back">
            </a>
            <p class="text-white font-bold text-base tracking-wide">Customer Info</p>
            <div class="w-12"></div>
        </div>
    </header>

    <div class="px-6 -mt-24 relative z-10 flex flex-col gap-6">
        
        <div class="bg-white p-5 rounded-[30px] shadow-[0_15px_30px_rgba(0,0,0,0.08)] border border-white animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="flex gap-4 mb-4">
                <div class="w-[90px] h-[90px] shrink-0 rounded-[20px] bg-gray-200 overflow-hidden">
                    <img src="{{ url('storage/private/' . $boardingHouse->thumbnail) }}" class="w-full h-full object-cover" alt="thumb">
                </div>
                <div class="flex flex-col gap-1 w-full justify-center">
                    <h2 class="font-bold text-lg text-[#234C6A] leading-tight line-clamp-2">{{ $boardingHouse->name }}</h2>
                    <div class="flex items-center gap-2 mt-1 opacity-70">
                        <img src="{{ asset('assets/images/icons/location.svg') }}" class="w-3.5 h-3.5" alt="loc">
                        <p class="text-xs text-gray-500">{{ $boardingHouse->city->name }}</p>
                    </div>
                </div>
            </div>
            <hr class="border-dashed border-gray-200 mb-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base text-[#234C6A]">{{ $room->name }}</h3>
                    <p class="text-xs text-gray-400 mt-1">{{ $room->capacity }} People • {{ $room->square_feet }} m²</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-lg text-[#FF9F1C]">
                        Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                    </p>
                    <span class="text-xs text-gray-400">/bulan</span>
                </div>
            </div>
        </div>

        <form action="{{ route('booking.information.save', $boardingHouse->slug) }}" method="POST" class="flex flex-col gap-5 animate-fade-in-up" style="animation-delay: 0.2s">
            @csrf
            
            <div class="flex flex-col gap-1 mb-2">
                <h1 class="font-bold text-xl text-[#234C6A]">Data Diri</h1>
                <p class="text-sm text-gray-400">Isi data yang valid untuk booking.</p>
            </div>

            <div class="flex flex-col gap-4">
                <div class="bg-white px-5 py-3.5 rounded-full border border-[#F1F2F6] flex items-center gap-3 focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm">
                    <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-5 h-5 opacity-40" alt="icon">
                    <div class="flex flex-col w-full">
                        <label class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" placeholder="Write your name">
                    </div>
                </div>
                @error('name') <p class="text-red-500 text-xs ml-4 -mt-3">{{ $message }}</p> @enderror

                <div class="bg-white px-5 py-3.5 rounded-full border border-[#F1F2F6] flex items-center gap-3 focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm">
                    <img src="{{ asset('assets/images/icons/sms.svg') }}" class="w-5 h-5 opacity-40" alt="icon">
                    <div class="flex flex-col w-full">
                        <label class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" placeholder="Write your email">
                    </div>
                </div>
                @error('email') <p class="text-red-500 text-xs ml-4 -mt-3">{{ $message }}</p> @enderror

                <div class="bg-white px-5 py-3.5 rounded-full border border-[#F1F2F6] flex items-center gap-3 focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm">
                    <img src="{{ asset('assets/images/icons/call.svg') }}" class="w-5 h-5 opacity-40" alt="icon">
                    <div class="flex flex-col w-full">
                        <label class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Phone Number</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number') }}" class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" placeholder="Write your phone">
                    </div>
                </div>
                @error('phone_number') <p class="text-red-500 text-xs ml-4 -mt-3">{{ $message }}</p> @enderror
            </div>

            <div class="bg-white p-5 rounded-[30px] border border-[#F1F2F6] shadow-sm flex flex-col gap-3">
                <p class="font-bold text-[#234C6A] text-sm">Duration (Months)</p>
                <div class="flex items-center justify-between bg-[#F8FAFC] p-3 rounded-[20px] border border-gray-100">
                    <button type="button" id="Minus" class="w-12 h-12 flex items-center justify-center bg-white rounded-[14px] shadow-sm hover:bg-gray-50 transition border border-gray-200 active:scale-95">
                        <img src="{{ asset('assets/images/icons/minus.svg') }}" class="w-5 h-5" alt="minus">
                    </button>
                    
                    <div class="flex flex-col items-center w-20">
                        <input id="Duration" type="text" name="duration" value="{{ old('duration', '1') }}" 
                               class="w-full text-center font-black text-3xl text-[#234C6A] bg-transparent outline-none pointer-events-none" readonly>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Bulan</span>
                    </div>
                    
                    <button type="button" id="Plus" class="w-12 h-12 flex items-center justify-center bg-[#234C6A] rounded-[14px] shadow-lg hover:bg-[#1A3C55] transition text-white active:scale-95">
                        <img src="{{ asset('assets/images/icons/plus.svg') }}" class="w-5 h-5 brightness-0 invert" alt="plus">
                    </button>
                </div>
            </div>

            <div class="bg-white p-5 rounded-[30px] border border-[#F1F2F6] shadow-sm flex flex-col gap-3">
                <p class="font-bold text-[#234C6A] text-sm">Moving Date</p>
                <div class="swiper w-full">
                    <div class="swiper-wrapper select-dates pb-4 pl-1">
                        </div>
                </div>
            </div>

            <div class="w-full h-32"></div>

            <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 w-full max-w-[480px] px-6 z-50">
                <div class="flex items-center justify-between rounded-full p-2 pl-6 bg-[#234C6A] shadow-[0_10px_40px_rgba(35,76,106,0.4)] ring-1 ring-white/10">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-white/60 font-medium">Grand Total</span>
                        <p id="price" class="font-bold text-xl text-white leading-tight">Rp 0</p>
                    </div>
                    <button type="submit" class="rounded-full py-3.5 px-8 bg-[#FF9F1C] hover:bg-[#FFB045] font-bold text-[#234C6A] transition-all shadow-lg active:scale-95 text-sm">
                        Book Now
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const defaultPrice = {{ $room->price_per_month }};
    </script>
    <script src="{{ asset('assets/js/cust-info.js') }}"></script>
@endsection