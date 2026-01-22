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
            <h1 class="font-extrabold text-3xl text-white leading-tight mb-2">Check Booking</h1>
            <p class="text-white/80 text-sm font-medium">Lacak status dan detail pesanan kosmu</p>
        </div>
    </header>

    <div class="px-6 -mt-20 relative z-10 animate-fade-in-up" style="animation-delay: 0.1s">
        <form action="{{ route('check-booking.show') }}" method="POST" 
              class="flex flex-col rounded-[30px] p-6 gap-6 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-white">
            @csrf
            
            <div class="flex flex-col gap-1 mb-2">
                <h2 class="font-bold text-xl text-[#234C6A]">Your Information</h2>
                <p class="text-sm text-gray-400">Pastikan data yang diisi sesuai saat booking.</p>
            </div>

            <div class="flex flex-col gap-5">
                
                <div class="flex flex-col gap-2">
                    <label class="text-[11px] font-bold text-[#234C6A] uppercase tracking-wider">Booking ID</label>
                    <div class="flex items-center w-full rounded-full px-5 py-3.5 bg-white border border-[#F1F2F6] focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm {{ $errors->has('code') ? 'border-red-500' : '' }}">
                        <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" class="w-5 h-5 opacity-40 mr-3" alt="icon">
                        <input type="text" name="code" value="{{ old('code') }}" 
                               class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" 
                               placeholder="TRX-12345678">
                    </div>
                    @error('code')
                        <p class="text-red-500 text-xs ml-3 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-[11px] font-bold text-[#234C6A] uppercase tracking-wider">Email Address</label>
                    <div class="flex items-center w-full rounded-full px-5 py-3.5 bg-white border border-[#F1F2F6] focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm {{ $errors->has('email') ? 'border-red-500' : '' }}">
                        <img src="{{ asset('assets/images/icons/sms.svg') }}" class="w-5 h-5 opacity-40 mr-3" alt="icon">
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" 
                               placeholder="example@email.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs ml-3 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-[11px] font-bold text-[#234C6A] uppercase tracking-wider">Phone Number</label>
                    <div class="flex items-center w-full rounded-full px-5 py-3.5 bg-white border border-[#F1F2F6] focus-within:border-[#234C6A] focus-within:ring-1 focus-within:ring-[#234C6A] transition-all shadow-sm {{ $errors->has('phone_number') ? 'border-red-500' : '' }}">
                        <img src="{{ asset('assets/images/icons/call.svg') }}" class="w-5 h-5 opacity-40 mr-3" alt="icon">
                        <input type="tel" name="phone_number" value="{{ old('phone_number') }}" 
                               class="w-full bg-transparent outline-none font-bold text-[#234C6A] placeholder-gray-300 text-sm" 
                               placeholder="08123456789">
                    </div>
                    @error('phone_number')
                        <p class="text-red-500 text-xs ml-3 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" 
                        class="mt-4 w-full rounded-full py-4 bg-[#FF9F1C] hover:bg-[#FFB045] font-extrabold text-[#234C6A] transition-all shadow-lg hover:shadow-xl active:scale-95 flex items-center justify-center gap-2">
                    View My Booking
                    <img src="{{ asset('assets/images/icons/arrow-right.svg') }}" class="w-5 h-5" alt="arrow">
                </button>

            </div>
        </form>
    </div>

    @include('includes.navigation')

</div>
@endsection