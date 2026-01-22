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

    @keyframes popIn {
        0% { opacity: 0; transform: scale(0.9); }
        70% { transform: scale(1.05); }
        100% { opacity: 1; transform: scale(1); }
    }
    .animate-pop-in { animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; opacity: 0; }
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative pb-32">
    
    <header class="relative bg-[#234C6A] px-6 pt-16 pb-32 rounded-b-[60px] shadow-xl overflow-hidden animate-slide-down">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <div class="relative z-10 text-center">
            <div class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm border border-white/20 animate-pop-in" style="animation-delay: 0.3s">
                <img src="{{ asset('assets/images/icons/security-card.svg') }}" class="w-10 h-10 brightness-0 invert" alt="success">
            </div>
            
            <h1 class="font-extrabold text-3xl text-white leading-tight mb-2 animate-fade-in-up" style="animation-delay: 0.4s">Booking Successful<br>Congratulations!</h1>
            <p class="text-white/80 text-sm font-medium animate-fade-in-up" style="animation-delay: 0.5s">Pesanan kamu berhasil dibuat.</p>
        </div>
    </header>

    <div class="px-6 -mt-20 relative z-10 flex flex-col gap-6">
        
        <div class="bg-white p-5 rounded-[30px] shadow-[0_15px_30px_rgba(0,0,0,0.08)] border border-white animate-fade-in-up" style="animation-delay: 0.6s">
            
            <div class="flex gap-4 mb-4">
                <div class="w-[90px] h-[90px] shrink-0 rounded-[20px] bg-gray-200 overflow-hidden">
                    <img src="{{ url('storage/private/' . $transaction->boardingHouse->thumbnail) }}" class="w-full h-full object-cover" alt="thumb">
                </div>
                <div class="flex flex-col gap-1 w-full justify-center">
                    <h2 class="font-bold text-lg text-[#234C6A] leading-tight line-clamp-2">{{ $transaction->boardingHouse->name }}</h2>
                    <div class="flex items-center gap-2 mt-1 opacity-70">
                        <img src="{{ asset('assets/images/icons/location.svg') }}" class="w-3.5 h-3.5" alt="loc">
                        <p class="text-xs text-gray-500">{{ $transaction->boardingHouse->city->name }}</p>
                    </div>
                    <div class="flex items-center gap-2 opacity-70">
                        <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-3.5 h-3.5" alt="cat">
                        <p class="text-xs text-gray-500">In {{ $transaction->boardingHouse->category->name }}</p>
                    </div>
                </div>
            </div>

            <hr class="border-dashed border-gray-200 mb-4">

            <div class="flex gap-4">
                <div class="w-[90px] h-[90px] shrink-0 rounded-[20px] bg-gray-200 overflow-hidden">
                    <img src="{{ url('storage/private/' . ($transaction->room->roomImages->first()->image ?? '')) }}" class="w-full h-full object-cover" alt="room">
                </div>
                <div class="flex flex-col gap-1 w-full justify-center">
                    <h3 class="font-bold text-lg text-[#234C6A]">{{ $transaction->room->name }}</h3>
                    <div class="flex flex-wrap gap-2 mt-1 opacity-70">
                        <p class="text-xs text-gray-500">{{ $transaction->room->capacity }} People • {{ $transaction->room->square_feet }} m²</p>
                    </div>
                    <div class="flex items-center gap-2 mt-2 opacity-70">
                        <img src="{{ asset('assets/images/icons/calendar.svg') }}" class="w-3.5 h-3.5" alt="calendar">
                        <p class="text-[10px] text-gray-500">
                            {{ \Carbon\Carbon::parse($transaction['start_date'])->isoFormat('D MMM Y') }} - 
                            {{ \Carbon\Carbon::parse($transaction['start_date'])->addMonths((int)$transaction['duration'])->isoFormat('D MMM Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-[30px] shadow-sm border border-[#F1F2F6] flex items-center justify-between animate-fade-in-up" style="animation-delay: 0.7s">
            <div class="flex flex-col gap-1">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Booking ID</p>
                <p class="text-xl font-extrabold text-[#234C6A]">{{ $transaction->code }}</p>
            </div>
            <div class="w-12 h-12 bg-[#F1F6FA] rounded-full flex items-center justify-center">
                <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" class="w-6 h-6 opacity-60" alt="icon">
            </div>
        </div>

        <div class="flex flex-col gap-3 animate-fade-in-up" style="animation-delay: 0.8s">
            
            <a href="{{ route('home') }}" class="w-full rounded-full py-4 bg-[#FF9F1C] hover:bg-[#FFB045] font-extrabold text-[#234C6A] text-center shadow-lg active:scale-95 transition-all">
                Explore Other Kos
            </a>
            
            <form action="{{ route('check-booking.show') }}" method="POST" class="w-full">
                @csrf
                <input type="hidden" name="code" value="{{ $transaction->code }}">
                <input type="hidden" name="email" value="{{ $transaction->email }}">
                <input type="hidden" name="phone_number" value="{{ $transaction->phone_number }}">
                
                <button type="submit" class="w-full rounded-full py-4 bg-white border border-[#F1F2F6] hover:bg-gray-50 font-bold text-[#234C6A] text-center shadow-sm active:scale-95 transition-all">
                    View My Booking
                </button>            
            </form>

        </div>

    </div>
</div>
@endsection