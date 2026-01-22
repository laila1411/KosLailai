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

    /* ANIMASI */
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-down { animation: slideDown 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
    
    @keyframes popInBottom {
        0% { opacity: 0; transform: translateY(40px) scale(0.95); }
        70% { opacity: 1; transform: translateY(-5px) scale(1.02); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    .animate-pop-in-bottom { animation: popInBottom 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; opacity: 0; }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translate(-50%, 100%); }
        to { opacity: 1; transform: translate(-50%, 0); }
    }
    .animate-slide-up-delayed { animation: slideUp 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; opacity: 0; animation-delay: 0.5s; }
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative pb-40">
    
    <header class="relative bg-[#234C6A] px-6 pt-10 pb-32 rounded-b-[60px] shadow-xl overflow-hidden animate-slide-down">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <div class="flex items-center justify-between relative z-10">
            <a href="{{ route('check-booking') }}" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md rounded-full border border-white/20 transition hover:bg-white/20 hover:scale-105 active:scale-95">
                <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="w-6 h-6 brightness-0 invert" alt="back">
            </a>
            <p class="text-white font-bold text-base tracking-wide">Booking Details</p>
            <div class="w-12"></div> </div>
    </header>

    <div class="px-6 -mt-24 relative z-10 flex flex-col gap-6">
        
        <div class="bg-white p-5 rounded-[30px] shadow-[0_15px_30px_rgba(0,0,0,0.08)] border border-white animate-pop-in-bottom" style="animation-delay: 0.1s">
            
            <div class="flex gap-4 mb-4">
                <div class="w-[90px] h-[90px] shrink-0 rounded-[20px] bg-gray-200 overflow-hidden">
                    <img src="{{ Storage::url('private/' . $transaction->boardingHouse->thumbnail) }}" class="w-full h-full object-cover" alt="thumb">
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
                    <img src="{{ Storage::url('private/' . ($transaction->room->roomImages->first()->image ?? '')) }}" class="w-full h-full object-cover" alt="room">
                </div>
                <div class="flex flex-col gap-1 w-full justify-center">
                    <h3 class="font-bold text-lg text-[#234C6A]">{{ $transaction->room->name }}</h3>
                    <div class="flex flex-wrap gap-2 mt-1 opacity-70">
                        <p class="text-xs text-gray-500">{{ $transaction->room->capacity }} People • {{ $transaction->room->square_feet }} m²</p>
                    </div>
                    <p class="font-extrabold text-lg text-[#FF9F1C] mt-1">
                        Rp {{ number_format($transaction->room->price_per_month, 0, ',', '.') }}<span class="text-xs font-normal text-gray-400">/bln</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="accordion-item bg-white rounded-[25px] border border-[#F1F2F6] shadow-sm overflow-hidden animate-pop-in-bottom" style="animation-delay: 0.2s">
            <button class="accordion-header w-full flex items-center justify-between p-5 bg-white transition-all active:bg-gray-50">
                <p class="font-bold text-[#234C6A] text-lg">Customer</p>
                <div class="icon-container w-8 h-8 rounded-full bg-[#F1F6FA] flex items-center justify-center transition-transform duration-300">
                    <img src="{{ asset('assets/images/icons/arrow-up.svg') }}" class="w-4 h-4 opacity-60" alt="icon">
                </div>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                <div class="p-5 pt-0 flex flex-col gap-4 border-t border-dashed border-gray-100 mt-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Name</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">{{ $transaction->name }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/sms.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Email</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm truncate max-w-[180px]">{{ $transaction->email }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/call.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Phone</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">{{ $transaction->phone_number }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion-item bg-white rounded-[25px] border border-[#F1F2F6] shadow-sm overflow-hidden animate-pop-in-bottom" style="animation-delay: 0.3s">
            <button class="accordion-header w-full flex items-center justify-between p-5 bg-white transition-all active:bg-gray-50">
                <p class="font-bold text-[#234C6A] text-lg">Booking Info</p>
                <div class="icon-container w-8 h-8 rounded-full bg-[#F1F6FA] flex items-center justify-center transition-transform duration-300">
                    <img src="{{ asset('assets/images/icons/arrow-up.svg') }}" class="w-4 h-4 opacity-60" alt="icon">
                </div>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                <div class="p-5 pt-0 flex flex-col gap-4 border-t border-dashed border-gray-100 mt-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/note-favorite.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Booking ID</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">{{ $transaction->code }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/clock.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Duration</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">{{ $transaction->duration }} Months</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Started At</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">
                            {{ \Carbon\Carbon::parse($transaction->start_date)->isoFormat('D MMMM Y') }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Ended At</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">
                            {{ \Carbon\Carbon::parse($transaction->start_date)->addMonths((int)$transaction->duration)->isoFormat('D MMMM Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion-item bg-white rounded-[25px] border border-[#F1F2F6] shadow-sm overflow-hidden animate-pop-in-bottom" style="animation-delay: 0.4s">
            <button class="accordion-header w-full flex items-center justify-between p-5 bg-white transition-all active:bg-gray-50">
                <p class="font-bold text-[#234C6A] text-lg">Payment</p>
                <div class="icon-container w-8 h-8 rounded-full bg-[#F1F6FA] flex items-center justify-center transition-transform duration-300">
                    <img src="{{ asset('assets/images/icons/arrow-up.svg') }}" class="w-4 h-4 opacity-60" alt="icon">
                </div>
            </button>
            
            @php
                $subtotal = $transaction->room->price_per_month * $transaction->duration;
                $tax = $subtotal * 0.11;
                $insurance = $subtotal * 0.01;
                $total = $subtotal + $tax + $insurance;
                $downPayment = $total * 0.3;
            @endphp

            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                <div class="p-5 pt-0 flex flex-col gap-4 border-t border-dashed border-gray-100 mt-2">
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/card-tick.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Method</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">
                            {{ $transaction->payment_method == 'full_payment' ? 'Full Payment 100%' : 'Down Payment 30%' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/receipt-2.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Kos Price</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">Rp {{ number_format($transaction->room->price_per_month, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/receipt-2.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Sub Total</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/receipt-disscount.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">PPN 11%</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">Rp {{ number_format($tax, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/security-user.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Insurance</p>
                        </div>
                        <p class="font-bold text-[#234C6A] text-sm">Rp {{ number_format($insurance, 0, ',', '.') }}</p>
                    </div>
                    
                    <hr class="border-dashed border-gray-200">

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/receipt-text.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Grand Total</p>
                        </div>
                        <p class="font-extrabold text-xl text-[#FF9F1C]">
                            Rp {{ number_format($transaction->payment_method === 'full_payment' ? $total : $downPayment, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between bg-[#F8FAFC] p-3 rounded-xl mt-2">
                        <div class="flex items-center gap-3 opacity-60">
                            <img src="{{ asset('assets/images/icons/security-card.svg') }}" class="w-5 h-5" alt="icon">
                            <p class="text-sm font-medium">Status</p>
                        </div>
                        @if ($transaction->payment_status === 'pending')
                            <span class="px-3 py-1 bg-[#FF9F1C]/10 text-[#FF9F1C] text-xs font-bold rounded-full border border-[#FF9F1C]/20">PENDING</span>
                        @elseif ($transaction->payment_status === 'paid')
                            <span class="px-3 py-1 bg-[#4ADE80]/10 text-[#22C55E] text-xs font-bold rounded-full border border-[#22C55E]/20">SUCCESS</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-500 text-xs font-bold rounded-full">CANCELLED</span>
                        @endif
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 w-full max-w-[480px] px-6 z-50 animate-slide-up-delayed">
        <a href="#" class="w-full flex items-center justify-center gap-2 rounded-full py-4 bg-[#234C6A] hover:bg-[#1A3C55] font-bold text-white text-sm shadow-[0_10px_20px_rgba(35,76,106,0.3)] transition-all active:scale-95">
            <img src="{{ asset('assets/images/icons/message-question.svg') }}" class="w-5 h-5 brightness-0 invert" alt="cs">
            Contact Customer Service
        </a>
    </div>

</div>

<script>
    document.querySelectorAll('.accordion-header').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.icon-container');

            // Toggle height untuk animasi slide
            if (content.style.maxHeight) {
                content.style.maxHeight = null;
                icon.style.transform = "rotate(0deg)";
            } else {
                // Tutup accordion lain jika ingin satu per satu (opsional)
                document.querySelectorAll('.accordion-content').forEach(c => c.style.maxHeight = null);
                document.querySelectorAll('.icon-container').forEach(i => i.style.transform = "rotate(0deg)");

                content.style.maxHeight = content.scrollHeight + "px";
                icon.style.transform = "rotate(180deg)";
            }
        });
    });
</script>
@endsection