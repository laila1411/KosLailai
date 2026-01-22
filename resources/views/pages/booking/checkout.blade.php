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

    /* Animation */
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
</style>

<div class="w-full max-w-[480px] mx-auto min-h-screen relative pb-40">
    
    <header class="relative bg-[#234C6A] px-6 pt-10 pb-32 rounded-b-[60px] shadow-xl overflow-hidden animate-slide-down">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <div class="flex items-center justify-between relative z-10">
            <a href="{{ url()->previous() }}" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md rounded-full border border-white/20 transition hover:bg-white/20 hover:scale-105 active:scale-95">
                <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" class="w-6 h-6 brightness-0 invert" alt="back">
            </a>
            <p class="text-white font-bold text-base tracking-wide">Checkout</p>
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
                    <div class="flex items-center gap-2 opacity-70">
                        <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-3.5 h-3.5" alt="cat">
                        <p class="text-xs text-gray-500">In {{ $boardingHouse->category->name }}</p>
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

        <div class="accordion group flex flex-col rounded-[25px] p-5 bg-white border border-[#F1F2F6] shadow-sm overflow-hidden has-[:checked]:!h-[68px] transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.2s">
            <label class="relative flex items-center justify-between cursor-pointer">
                <p class="font-bold text-[#234C6A] text-lg">Customer Details</p>
                <div class="w-8 h-8 rounded-full bg-[#F1F6FA] flex items-center justify-center transition-transform duration-300 group-has-[:checked]:rotate-180">
                    <img src="{{ asset('assets/images/icons/arrow-up.svg') }}" class="w-4 h-4 opacity-60" alt="icon">
                </div>
                <input type="checkbox" class="absolute hidden">
            </label>
            <div class="flex flex-col gap-4 pt-5 border-t border-dashed border-gray-100 mt-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 opacity-60">
                        <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" class="w-5 h-5" alt="icon">
                        <p class="text-sm font-medium">Name</p>
                    </div>
                    <p class="font-bold text-[#234C6A] text-sm">{{ $transaction['name'] }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 opacity-60">
                        <img src="{{ asset('assets/images/icons/sms.svg') }}" class="w-5 h-5" alt="icon">
                        <p class="text-sm font-medium">Email</p>
                    </div>
                    <p class="font-bold text-[#234C6A] text-sm truncate max-w-[180px]">{{ $transaction['email'] }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 opacity-60">
                        <img src="{{ asset('assets/images/icons/call.svg') }}" class="w-5 h-5" alt="icon">
                        <p class="text-sm font-medium">Phone</p>
                    </div>
                    <p class="font-bold text-[#234C6A] text-sm">{{ $transaction['phone_number'] }}</p>
                </div>
            </div>
        </div>

        <div class="accordion group flex flex-col rounded-[25px] p-5 bg-white border border-[#F1F2F6] shadow-sm overflow-hidden has-[:checked]:!h-[68px] transition-all duration-300 animate-fade-in-up" style="animation-delay: 0.3s">
            <label class="relative flex items-center justify-between cursor-pointer">
                <p class="font-bold text-[#234C6A] text-lg">Booking Info</p>
                <div class="w-8 h-8 rounded-full bg-[#F1F6FA] flex items-center justify-center transition-transform duration-300 group-has-[:checked]:rotate-180">
                    <img src="{{ asset('assets/images/icons/arrow-up.svg') }}" class="w-4 h-4 opacity-60" alt="icon">
                </div>
                <input type="checkbox" class="absolute hidden">
            </label>
            <div class="flex flex-col gap-4 pt-5 border-t border-dashed border-gray-100 mt-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 opacity-60">
                        <img src="{{ asset('assets/images/icons/clock.svg') }}" class="w-5 h-5" alt="icon">
                        <p class="text-sm font-medium">Duration</p>
                    </div>
                    <p class="font-bold text-[#234C6A] text-sm">{{ $transaction['duration'] }} Months</p>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 opacity-60">
                        <img src="{{ asset('assets/images/icons/calendar.svg') }}" class="w-5 h-5" alt="icon">
                        <p class="text-sm font-medium">Started At</p>
                    </div>
                    <p class="font-bold text-[#234C6A] text-sm">
                        {{ \Carbon\Carbon::parse($transaction['start_date'])->isoFormat('D MMMM Y') }}
                    </p>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 opacity-60">
                        <img src="{{ asset('assets/images/icons/calendar.svg') }}" class="w-5 h-5" alt="icon">
                        <p class="text-sm font-medium">Ended At</p>
                    </div>
                    <p class="font-bold text-[#234C6A] text-sm">
                        {{ \Carbon\Carbon::parse($transaction['start_date'])->addMonths((int)$transaction['duration'])->isoFormat('D MMMM Y') }}
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('booking.payment', $boardingHouse->slug) }}" method="POST" class="flex flex-col gap-6 animate-fade-in-up" style="animation-delay: 0.4s">
            @csrf
            
            <div id="PaymentOptions" class="flex flex-col rounded-[30px] bg-white border border-[#F1F2F6] shadow-sm p-5 gap-4">
                <p class="font-bold text-[#234C6A] text-sm mb-1">Payment Method</p>
                
                <div id="TabButton-Container" class="flex items-center justify-between bg-[#F8FAFC] p-1 rounded-full relative">
                    <label class="tab-link relative flex-1 flex flex-col items-center justify-center cursor-pointer py-3 z-10" data-target-tab="#DownPayment-Tab">
                        <input type="radio" name="payment_method" value="down_payment" class="peer absolute -z-10 opacity-0" checked>
                        <div class="flex items-center gap-2 transition-all duration-300 opacity-50 peer-checked:opacity-100">
                            <p class="font-bold text-sm text-[#234C6A]">Down Payment</p>
                        </div>
                        <div class="absolute bottom-1 w-1/3 h-1 bg-[#FF9F1C] rounded-full opacity-0 peer-checked:opacity-100 transition-all"></div>
                    </label>

                    <div class="w-[1px] h-6 bg-gray-200"></div>

                    <label class="tab-link relative flex-1 flex flex-col items-center justify-center cursor-pointer py-3 z-10" data-target-tab="#FullPayment-Tab">
                        <input type="radio" name="payment_method" value="full_payment" class="peer absolute -z-10 opacity-0">
                        <div class="flex items-center gap-2 transition-all duration-300 opacity-50 peer-checked:opacity-100">
                            <p class="font-bold text-sm text-[#234C6A]">Full Payment</p>
                        </div>
                        <div class="absolute bottom-1 w-1/3 h-1 bg-[#FF9F1C] rounded-full opacity-0 peer-checked:opacity-100 transition-all"></div>
                    </label>
                </div>

                <div id="TabContent-Container" class="mt-2">
                    @php
                        $subtotal = $room->price_per_month * $transaction['duration'];
                        $tax = $subtotal * 0.11;
                        $insurance = $subtotal * 0.01;
                        $total = $subtotal + $tax + $insurance;
                        $downPayment = $total * 0.3;
                    @endphp

                    <div id="DownPayment-Tab" class="tab-content flex flex-col gap-3">
                        <div class="bg-[#FFF8ED] p-3 rounded-xl border border-[#FFE0B2] mb-2">
                            <p class="text-xs text-[#FF9F1C] leading-relaxed">
                                💡 Anda cukup membayar <strong>30%</strong> sekarang. Sisa pelunasan dilakukan saat survey lokasi.
                            </p>
                        </div>
                        
                        <div class="flex justify-between text-sm"><span class="text-gray-400">Down Payment (30%)</span> <span class="font-bold text-[#234C6A]">Rp {{ number_format($downPayment, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-400">PPN 11%</span> <span class="font-bold text-[#234C6A]">Rp {{ number_format($tax, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-400">Insurance</span> <span class="font-bold text-[#234C6A]">Rp {{ number_format($insurance, 0, ',', '.') }}</span></div>
                        
                        <div class="border-t border-dashed border-gray-200 my-2"></div>
                        
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-[#234C6A]">Total Bayar Sekarang</span>
                            <span id="downPaymentPrice" class="font-extrabold text-xl text-[#FF9F1C]">Rp {{ number_format($downPayment, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div id="FullPayment-Tab" class="tab-content flex flex-col gap-3 hidden">
                        <div class="bg-[#E6F6EC] p-3 rounded-xl border border-[#A8E6C3] mb-2">
                            <p class="text-xs text-[#2D8A56] leading-relaxed">
                                ✅ Bayar lunas sekarang untuk prioritas utama dan proses check-in lebih cepat.
                            </p>
                        </div>

                        <div class="flex justify-between text-sm"><span class="text-gray-400">Sub Total</span> <span class="font-bold text-[#234C6A]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-400">PPN 11%</span> <span class="font-bold text-[#234C6A]">Rp {{ number_format($tax, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-gray-400">Insurance</span> <span class="font-bold text-[#234C6A]">Rp {{ number_format($insurance, 0, ',', '.') }}</span></div>
                        
                        <div class="border-t border-dashed border-gray-200 my-2"></div>

                        <div class="flex justify-between items-center">
                            <span class="font-bold text-[#234C6A]">Total Bayar</span>
                            <span id="fullPaymentPrice" class="font-extrabold text-xl text-[#FF9F1C]">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full h-32"></div>

            <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 w-full max-w-[480px] px-6 z-50">
                <div class="flex items-center justify-between rounded-full p-2 pl-6 bg-[#234C6A] shadow-[0_10px_40px_rgba(35,76,106,0.4)] ring-1 ring-white/10">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-white/60 font-medium">Grand Total</span>
                        <p id="price" class="font-bold text-xl text-white leading-tight">Rp {{ number_format($downPayment, 0, ',', '.') }}</p>
                    </div>
                    <button type="submit" class="rounded-full py-3.5 px-8 bg-[#FF9F1C] hover:bg-[#FFB045] font-bold text-[#234C6A] transition-all shadow-lg active:scale-95 text-sm flex items-center gap-2">
                        Pay Now
                        <img src="{{ asset('assets/images/icons/arrow-right.svg') }}" class="w-4 h-4" alt="">
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/accodion.js') }}"></script>
    <script src="{{ asset('assets/js/checkout.js') }}"></script>
@endsection