@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* --- PERBAIKAN BACKGROUND FULL SCREEN --- */
    #Content-Container {
        background-color: #F1F6FA !important;
        box-shadow: 0 0 60px rgba(0,0,0,0.1) !important;
        padding: 0 !important;
        max-width: 480px; 
        margin: 0 auto;   
        min-height: 100vh; /* Memastikan full layar */
        display: flex;
        flex-direction: column;
    }

    :root {
        --primary-navy: #234C6A;
        --accent-orange: #FF9F1C;
        --bg-app: #F1F6FA;      
        --text-dark: #1E293B;
        --text-grey: #94A3B8;
        --white: #ffffff;
    }

    /* --- HEADER DENGAN DEKORASI --- */
    .hero-header {
        background: var(--primary-navy);
        padding: 60px 24px 50px;
        border-radius: 0 0 45px 45px;
        position: relative;
        overflow: hidden; /* Agar dekorasi tidak keluar */
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        z-index: 2;
        flex-shrink: 0;
    }

    /* Dekorasi Lingkaran Halus di Header */
    .header-decoration {
        position: absolute;
        top: -50px; right: -50px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .header-decoration-2 {
        position: absolute;
        bottom: -30px; left: -30px;
        width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* --- NAVIGATION --- */
    .nav-bar {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; position: relative; z-index: 10;
    }
    .back-btn {
        width: 45px; height: 45px; background: rgba(255,255,255,0.1); 
        display: flex; align-items: center; justify-content: center; 
        border-radius: 50%; backdrop-filter: blur(5px); transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .back-btn:hover { background: rgba(255,255,255,0.2); transform: scale(1.05); }
    .back-btn img { filter: brightness(0) invert(1); width: 22px; }
    .page-title { color: white; font-weight: 700; font-size: 16px; letter-spacing: 0.5px; }

    /* --- HEADER INFO --- */
    .header-info { color: white; display: flex; justify-content: space-between; align-items: flex-end; position: relative; z-index: 10; }
    .header-text h1 { font-size: 24px; font-weight: 800; margin: 0; line-height: 1.2; }
    .header-text p { margin: 6px 0 0; font-size: 13px; opacity: 0.8; font-weight: 500; }
    
    .rating-badge {
        background: rgba(255,255,255,0.15); padding: 10px 18px; border-radius: 18px;
        backdrop-filter: blur(10px); display: flex; flex-direction: column; align-items: center; gap: 2px;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .rating-badge img { width: 20px; margin-bottom: 2px; }
    .rating-badge p { margin: 0; font-weight: 800; font-size: 13px; color: var(--accent-orange); }

    /* --- LIST KOS --- */
    .result-list {
        padding: 24px; 
        display: flex; flex-direction: column; gap: 16px; 
        margin-top: 10px; 
        flex-grow: 1; /* Mengisi sisa ruang ke bawah */
    }
    
    .kos-card {
        background: var(--primary-navy); 
        border-radius: 26px; 
        padding: 12px; 
        display: flex; gap: 15px; 
        text-decoration: none; 
        box-shadow: 0 10px 25px rgba(35, 76, 106, 0.1);
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.05);
        position: relative; /* Untuk arrow absolute */
    }
    .kos-card:hover { transform: translateY(-5px); background: #1A3C55; box-shadow: 0 15px 35px rgba(35, 76, 106, 0.2); }
    
    .card-img { 
        width: 110px; height: 130px; border-radius: 20px; 
        overflow: hidden; flex-shrink: 0; 
    }
    .card-img img { width: 100%; height: 100%; object-fit: cover; }
    
    .card-info { 
        flex: 1; display: flex; flex-direction: column; justify-content: center; 
        padding-right: 30px; /* Memberi ruang untuk icon panah */
    }
    
    .card-info h3 { margin: 0 0 8px; font-size: 16px; font-weight: 700; color: white; line-height: 1.3; }
    
    .meta-row { display: flex; align-items: center; gap: 6px; margin-bottom: 5px; }
    .meta-row img { width: 14px; opacity: 0.6; }
    .meta-row p { margin: 0; font-size: 12px; color: rgba(255,255,255,0.7); font-weight: 500; }
    
    .price { 
        margin-top: 10px; font-size: 15px; font-weight: 800; color: var(--accent-orange); 
    }
    .price span { font-weight: 500; font-size: 11px; color: rgba(255,255,255,0.5); margin-left: 2px; }

    /* ICON PANAH (ACTION) */
    .action-arrow {
        position: absolute;
        right: 20px; top: 50%; transform: translateY(-50%);
        width: 24px; height: 24px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
    }
    .action-arrow img { width: 12px; filter: brightness(0) invert(1); opacity: 0.8; }

    /* ANIMASI MASUK */
    .reveal { opacity: 0; transform: translateY(20px); transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }

    .empty-state { 
        text-align: center; padding: 50px 0; color: var(--text-grey); font-size: 14px; font-weight: 500;
        display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;
    }
</style>

<div class="app-container">
    
    <div class="hero-header reveal">
        <div class="header-decoration"></div>
        <div class="header-decoration-2"></div>

        <div class="nav-bar">
            <a href="{{ route('home') }}" class="back-btn">
                <img src="{{ asset('assets/images/icons/arrow-left.svg') }}" alt="back">
            </a>
            <p class="page-title">Browse Koskos</p>
            <div style="width:45px;"></div> 
        </div>

        <div class="header-info">
            <div class="header-text">
                <h1>Kos in {{ $category->name }}</h1>
                <p>Tersedia {{ $category->boardingHouses->count() }} Kos Pilihan</p>
            </div>
            <div class="rating-badge">
                <img src="{{ asset('assets/images/icons/star.svg') }}" alt="star">
                <p>4.8/5</p>
            </div>
        </div>
    </div>

    <section class="result-list reveal">
        @forelse($category->boardingHouses as $boardingHouse)
        <a href="{{ route('boarding-house.show', $boardingHouse->slug) }}" class="kos-card">
            <div class="card-img">
                <img src="{{ url('storage/private/' . $boardingHouse->thumbnail) }}" alt="{{ $boardingHouse->name }}">
            </div>
            
            <div class="card-info">
                <h3>{{ $boardingHouse->name }}</h3>
                
                <div class="meta-row">
                    <img src="{{ asset('assets/images/icons/location.svg') }}" alt="loc">
                    <p>{{ $boardingHouse->city->name }}</p>
                </div>
                
                <div class="meta-row">
                    <img src="{{ asset('assets/images/icons/profile-2user.svg') }}" alt="user">
                    <p>{{ $boardingHouse->rooms->count() }} Rooms Available</p>
                </div>

                <div class="price">
                    Rp {{ number_format($boardingHouse->price, 0, ',', '.') }}<span>/bulan</span>
                </div>
            </div>

            <div class="action-arrow">
                <img src="{{ asset('assets/images/icons/arrow-right.svg') }}" alt="go">
            </div>
        </a>
        @empty
        <div class="empty-state">
            <img src="{{ asset('assets/images/icons/search-status.svg') }}" style="width: 50px; opacity: 0.3; margin-bottom: 15px;">
            <p>Belum ada kos tersedia untuk kategori ini.</p>
            <a href="{{ route('home') }}" style="margin-top:10px; color: var(--primary-navy); font-weight:700;">Cari Lainnya</a>
        </div>
        @endforelse
    </section>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const reveals = document.querySelectorAll(".reveal");
        setTimeout(() => {
            reveals.forEach((el, index) => {
                setTimeout(() => { el.classList.add('active'); }, index * 100);
            });
        }, 100);
    });
</script>
@endsection