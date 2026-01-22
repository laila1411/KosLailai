@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    /* --- CSS RESET --- */
    html, body { margin: 0; padding: 0; width: 100%; height: 100%; background-color: #E2E8F0; }
    
    #Content-Container { 
        background-color: #1F3B57 !important; 
        width: 100%; max-width: 480px; min-height: 100vh; 
        margin: 0 auto; display: flex; flex-direction: column; 
        position: relative; overflow-x: hidden; 
    }

    /* UTILITY CLASSES UNTUK TABS (PENTING!) */
    .d-none { display: none !important; }
    .d-flex { display: flex !important; }

    /* HERO */
    .gallery-container { position: relative; width: 100%; height: 380px; flex-shrink: 0; }
    .gallery-img { width: 100%; height: 100%; object-fit: cover; }
    .top-nav { position: absolute; top: 40px; left: 0; width: 100%; display: flex; justify-content: space-between; padding: 0 24px; z-index: 20; }
    .nav-btn { width: 44px; height: 44px; background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    
    /* DETAIL CARD */
    .detail-card { 
        background-color: #1F3B57; 
        border-radius: 40px 40px 0 0; margin-top: -50px; 
        position: relative; z-index: 15; padding-bottom: 120px; 
        color: white;
    }
    .title-section { padding: 30px 24px 20px; }
    .title-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;}
    .title-text h1 { font-size: 24px; font-weight: 800; margin: 0; }
    
    /* TABS BUTTONS */
    .tabs-container { 
        display: flex; overflow-x: auto; gap: 10px; padding: 0 24px 20px; 
        scrollbar-width: none;
    }
    .tab-btn { 
        padding: 10px 20px; border-radius: 30px; font-size: 13px; font-weight: 600; 
        border: 1px solid rgba(255,255,255,0.2); background: transparent; 
        color: #CBD5E1; white-space: nowrap; cursor: pointer;
    }
    /* State Active untuk Tombol */
    .tab-btn.active { 
        background: #FF9F1C; color: #1F3B57; border-color: #FF9F1C; font-weight: 800; 
    }

    /* TAB CONTENT AREA */
    .tab-content-area { padding: 0 24px; min-height: 200px; }
    
    .tab-pane { 
        flex-direction: column; gap: 15px; 
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    /* INFO CARDS */
    .info-card { background: #2A4A6B; border-radius: 18px; padding: 14px; display: flex; gap: 15px; align-items: flex-start; }
    .card-thumb { width: 90px; height: 70px; border-radius: 12px; overflow: hidden; flex-shrink: 0; }
    .card-thumb img { width: 100%; height: 100%; object-fit: cover; }
    
    /* BOTTOM NAV */
    .bottom-nav { position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); width: 100%; max-width: 440px; padding: 0 20px; z-index: 50; }
    .booking-bar { background: #2A4A6B; padding: 12px 14px 12px 24px; border-radius: 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.4); }
    .book-btn { background: #FF9F1C; color: #1F3B57; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-weight: 800; font-size: 14px; }
</style>

<div id="Content-Container">
    
    <div class="gallery-container">
        <div class="top-nav">
            <a href="{{ route('home') }}" class="nav-btn">
                <img src="{{ asset('assets/images/icons/arrow-left-transparent.svg') }}" style="width: 22px;">
            </a>
        </div>
        <div class="swiper-gallery w-full h-full">
            <div class="swiper-wrapper">
                @if($boardingHouse->rooms->first() && $boardingHouse->rooms->first()->roomImages->count() > 0)
                    @foreach($boardingHouse->rooms->first()->roomImages as $image)
                        <div class="swiper-slide w-full h-full">
                            <img src="{{ url('storage/private/' . $image->image) }}" class="gallery-img">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide w-full h-full">
                        <img src="{{ url('storage/private/' . $boardingHouse->thumbnail) }}" class="gallery-img">
                    </div>
                @endif
            </div>
        </div>
    </div>

    <main class="detail-card">
        <div class="title-section">
            <div class="title-row">
                <div class="title-text"><h1>{{ $boardingHouse->name }}</h1></div>
            </div>
            <p style="color: #CBD5E1; font-size: 14px; line-height: 1.6;">
                {!! $boardingHouse->description !!}
            </p>
        </div>

        <div class="tabs-container">
            <button class="tab-btn active" onclick="switchTab(event, 'Bonus')">Bonus</button>
            <button class="tab-btn" onclick="switchTab(event, 'Testi')">Testimoni</button>
            <button class="tab-btn" onclick="switchTab(event, 'Rules')">Rules</button>
            <button class="tab-btn" onclick="switchTab(event, 'Contact')">Contact</button>
        </div>

        <div class="tab-content-area">
            
            <div id="Bonus" class="tab-pane d-flex">
                @foreach ($boardingHouse->bonuses as $bonus)
                <div class="info-card">
                    <div class="card-thumb"><img src="{{ url('storage/private/' . $bonus->image) }}"></div>
                    <div style="flex:1">
                        <h4 style="margin:0 0 5px; color:white">{{ $bonus->name }}</h4>
                        <p style="margin:0; font-size:12px; color:#CBD5E1">{{ Str::limit($bonus->description, 60) }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div id="Testi" class="tab-pane d-none">
                @forelse ($boardingHouse->testimonials as $testimonial)
                <div class="info-card" style="flex-direction: column;">
                    <div style="display:flex; gap:10px; align-items:center;">
                        <img src="{{ url('storage/private/' . $testimonial->photo) }}" style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                        <div>
                            <h4 style="margin:0; color:white; font-size:14px;">{{ $testimonial->name }}</h4>
                        </div>
                    </div>
                    <p style="margin:0; font-style:italic; color:#CBD5E1; font-size:13px;">"{{ $testimonial->content }}"</p>
                </div>
                @empty
                <p style="color: #CBD5E1; text-align: center;">Belum ada testimoni.</p>
                @endforelse
            </div>

            <div id="Rules" class="tab-pane d-none">
                <div class="info-card">
                    <p style="margin:0; color:#CBD5E1; font-size:13px;">
                        🚫 Dilarang membawa hewan.<br>
                        🕙 Jam malam 22:00.<br>
                        🚭 Dilarang merokok.
                    </p>
                </div>
            </div>

            <div id="Contact" class="tab-pane d-none">
                <div class="info-card">
                    <p style="margin:0; color:#CBD5E1; font-size:13px;">
                        📞 WA: 0812-3456-7890<br>
                        📧 Email: help@ngekos.com
                    </p>
                </div>
            </div>

        </div>
    </main>

    <div class="bottom-nav">
        <div class="booking-bar">
            <div>
                <p style="color:white; font-weight:800; font-size:18px; margin:0;">Rp {{ number_format($boardingHouse->price, 0, ',', '.') }}</p>
                <span style="color:white; font-size:12px;">/bulan</span>
            </div>
            <a href="{{ route('boarding-house.rooms', ['slug' => $boardingHouse->slug]) }}" class="book-btn">Book Now</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // 1. SWIPER INIT
    new Swiper('.swiper-gallery', {
        loop: true, autoplay: { delay: 3000 }, effect: 'fade'
    });

    // 2. TAB LOGIC (SIMPLE & ROBUST)
    function switchTab(event, tabId) {
        console.log("Tombol diklik:", tabId); // Cek Console Browser (F12) jika masih error

        // A. Sembunyikan SEMUA konten tab (tambah class d-none, hapus d-flex)
        var allPanes = document.getElementsByClassName('tab-pane');
        for (var i = 0; i < allPanes.length; i++) {
            allPanes[i].classList.remove('d-flex');
            allPanes[i].classList.add('d-none');
        }

        // B. Matikan status active di SEMUA tombol
        var allBtns = document.getElementsByClassName('tab-btn');
        for (var i = 0; i < allBtns.length; i++) {
            allBtns[i].classList.remove('active');
        }

        // C. Tampilkan HANYA tab yang dipilih (hapus d-none, tambah d-flex)
        var targetPane = document.getElementById(tabId);
        if(targetPane) {
            targetPane.classList.remove('d-none');
            targetPane.classList.add('d-flex');
        } else {
            console.error("ID Tab tidak ditemukan:", tabId);
        }

        // D. Aktifkan tombol yang diklik
        event.currentTarget.classList.add('active');
    }
</script>
@endsection