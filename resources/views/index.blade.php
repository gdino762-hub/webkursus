@extends('layouts.app')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    /* ============================================
       NEXTGEN HOME - DESIGN SYSTEM
       Clean Minimalist Educational Platform
       ============================================ */
    
    .nextgen-home {
        --ng-primary: #B86B12;
        --ng-primary-dark: #9a5a0f;
        --ng-secondary: #182230;
        --ng-background: #FAF9F6;
        --ng-surface: #FFFFFF;
        --ng-accent: #F5D9A8;
        --ng-heading: #17202E;
        --ng-body: #475467;
        --ng-border: #E7E5E0;
        --ng-success: #059669;
        
        --ng-shadow-sm: 0 1px 2px rgba(23, 32, 46, 0.04);
        --ng-shadow-md: 0 4px 12px rgba(23, 32, 46, 0.08);
        --ng-shadow-lg: 0 12px 24px rgba(23, 32, 46, 0.12);
        --ng-shadow-xl: 0 20px 40px rgba(23, 32, 46, 0.16);
        
        --ng-radius-sm: 8px;
        --ng-radius-md: 12px;
        --ng-radius-lg: 16px;
        --ng-radius-xl: 20px;
        
        --ng-transition: 220ms cubic-bezier(0.4, 0, 0.2, 1);
        
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        line-height: 1.6;
        color: var(--ng-body);
    }
    
    .nextgen-home h1,
    .nextgen-home h2,
    .nextgen-home h3,
    .nextgen-home h4 {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--ng-heading);
        line-height: 1.25;
        letter-spacing: -0.02em;
    }
    
    /* ============================================
       HERO SECTION
       ============================================ */
    
    .ng-hero {
        position: relative;
        min-height: clamp(560px, 75vh, 720px);
        background: linear-gradient(135deg, var(--ng-secondary) 0%, #2a3744 100%);
        overflow: hidden;
    }
    
    .ng-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(circle at 20% 30%, rgba(184, 107, 18, 0.12) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(245, 217, 168, 0.08) 0%, transparent 50%);
        pointer-events: none;
    }
    
    .ng-hero::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 120px;
        background: linear-gradient(to top, var(--ng-background), transparent);
        pointer-events: none;
    }
    
    .ng-hero-content {
        position: relative;
        z-index: 1;
        padding: clamp(60px, 10vh, 100px) 0 clamp(80px, 12vh, 140px);
    }
    
    .ng-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: rgba(255, 255, 255, 0.95);
        font-size: 0.875rem;
        font-weight: 500;
        letter-spacing: 0.01em;
        margin-bottom: 24px;
    }
    
    .ng-badge-icon {
        width: 16px;
        height: 16px;
        color: var(--ng-accent);
    }
    
    .ng-hero-title {
        font-size: clamp(2.5rem, 5vw + 1rem, 4rem);
        font-weight: 800;
        color: #FFFFFF;
        margin-bottom: 20px;
        line-height: 1.15;
    }
    
    .ng-hero-accent {
        color: var(--ng-accent);
        position: relative;
        display: inline-block;
    }
    
    .ng-hero-lead {
        font-size: clamp(1.0625rem, 2vw, 1.25rem);
        color: rgba(255, 255, 255, 0.85);
        font-weight: 400;
        max-width: 540px;
        margin-bottom: 32px;
        line-height: 1.65;
    }
    
    .ng-hero-cta {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 48px;
    }
    
    .ng-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        border-radius: var(--ng-radius-md);
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: all var(--ng-transition);
        cursor: pointer;
        border: 2px solid transparent;
        white-space: nowrap;
    }
    
    .ng-btn-primary {
        background: var(--ng-primary);
        color: #FFFFFF;
        box-shadow: 0 4px 14px rgba(184, 107, 18, 0.3);
    }
    
    .ng-btn-primary:hover,
    .ng-btn-primary:focus-visible {
        background: var(--ng-primary-dark);
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(184, 107, 18, 0.4);
    }
    
    .ng-btn-secondary {
        background: transparent;
        color: #FFFFFF;
        border-color: rgba(255, 255, 255, 0.3);
    }
    
    .ng-btn-secondary:hover,
    .ng-btn-secondary:focus-visible {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.5);
        color: #FFFFFF;
        transform: translateY(-2px);
    }
    
    .ng-btn:focus-visible {
        outline: 3px solid rgba(184, 107, 18, 0.5);
        outline-offset: 2px;
    }
    
    .ng-btn-icon {
        width: 20px;
        height: 20px;
        transition: transform var(--ng-transition);
    }
    
    .ng-btn:hover .ng-btn-icon {
        transform: translateX(3px);
    }
    
    .ng-hero-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 32px;
    }
    
    .ng-stat {
        position: relative;
        padding-left: 20px;
    }
    
    .ng-stat::before {
        content: '';
        position: absolute;
        left: 0;
        top: 4px;
        bottom: 4px;
        width: 3px;
        background: linear-gradient(to bottom, var(--ng-primary), var(--ng-accent));
        border-radius: 999px;
    }
    
    .ng-stat-value {
        display: block;
        font-size: 2rem;
        font-weight: 700;
        color: #FFFFFF;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    
    .ng-stat-label {
        display: block;
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 500;
    }
    
    .ng-hero-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .ng-hero-image {
        position: relative;
        max-width: 380px;
        width: 100%;
        filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.3));
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
    
    @media (prefers-reduced-motion: reduce) {
        .ng-hero-image {
            animation: none;
        }
    }
    
    /* ============================================
       SECTION HEADER
       ============================================ */
    
    .ng-section {
        padding: clamp(60px, 10vh, 100px) 0;
        background: var(--ng-background);
    }
    
    .ng-section-alt {
        background: var(--ng-surface);
    }
    
    .ng-section-header {
        text-align: center;
        margin-bottom: 56px;
    }
    
    .ng-kicker {
        display: inline-block;
        font-size: 0.8125rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--ng-primary);
        margin-bottom: 12px;
    }
    
    .ng-section-title {
        font-size: clamp(2rem, 4vw, 2.75rem);
        font-weight: 700;
        margin-bottom: 16px;
    }
    
    .ng-section-lead {
        font-size: 1.125rem;
        color: var(--ng-body);
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.7;
    }
    
    /* ============================================
       ABOUT SECTION - EDITORIAL LAYOUT
       ============================================ */
    
    .ng-about-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        align-items: start;
    }
    
    @media (min-width: 992px) {
        .ng-about-grid {
            grid-template-columns: 5fr 7fr;
            gap: 80px;
        }
    }
    
    .ng-about-content h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 16px;
    }
    
    .ng-about-content p {
        font-size: 1.0625rem;
        line-height: 1.75;
        color: var(--ng-body);
    }
    
    .ng-about-content p + p {
        margin-top: 16px;
    }
    
    /* ============================================
       VISION MISSION - MINIMALIST CARDS
       ============================================ */
    
    .ng-vision-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    @media (min-width: 768px) {
        .ng-vision-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    .ng-vision-card {
        position: relative;
        background: var(--ng-surface);
        border-radius: var(--ng-radius-lg);
        padding: 36px 32px;
        border: 1px solid var(--ng-border);
        transition: all var(--ng-transition);
        overflow: hidden;
    }
    
    .ng-vision-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--ng-primary), var(--ng-accent));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform var(--ng-transition);
    }
    
    .ng-vision-card:hover::before {
        transform: scaleX(1);
    }
    
    .ng-vision-card:hover {
        border-color: var(--ng-accent);
        box-shadow: var(--ng-shadow-lg);
        transform: translateY(-4px);
    }
    
    .ng-vision-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--ng-radius-md);
        background: linear-gradient(135deg, rgba(184, 107, 18, 0.1), rgba(245, 217, 168, 0.15));
        margin-bottom: 20px;
    }
    
    .ng-vision-icon svg {
        width: 28px;
        height: 28px;
        color: var(--ng-primary);
    }
    
    .ng-vision-card h4 {
        font-size: 1.375rem;
        font-weight: 700;
        margin-bottom: 12px;
    }
    
    .ng-vision-card p {
        font-size: 1rem;
        line-height: 1.65;
        color: var(--ng-body);
        margin: 0;
    }
    
    /* ============================================
       INFO CARDS - COMPACT
       ============================================ */
    
    .ng-info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        margin-top: 32px;
    }
    
    @media (min-width: 768px) {
        .ng-info-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    .ng-info-card {
        display: flex;
        align-items: center;
        gap: 16px;
        background: var(--ng-surface);
        border: 1px solid var(--ng-border);
        border-radius: var(--ng-radius-md);
        padding: 20px 24px;
        transition: all var(--ng-transition);
    }
    
    .ng-info-card:hover {
        border-color: var(--ng-primary);
        box-shadow: var(--ng-shadow-md);
        transform: translateX(4px);
    }
    
    .ng-info-icon {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(184, 107, 18, 0.12), rgba(245, 217, 168, 0.18));
    }
    
    .ng-info-icon svg {
        width: 24px;
        height: 24px;
        color: var(--ng-primary);
    }
    
    .ng-info-label {
        font-size: 0.8125rem;
        color: var(--ng-body);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 2px;
    }
    
    .ng-info-value {
        font-size: 1.0625rem;
        font-weight: 600;
        color: var(--ng-heading);
        line-height: 1.3;
    }
    
    /* ============================================
       WHATSAPP FLOAT
       ============================================ */
    
    .ng-wa-float {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 1080;
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ng-success);
        color: #FFFFFF;
        border-radius: 50%;
        box-shadow: 0 4px 16px rgba(5, 150, 105, 0.4);
        transition: all var(--ng-transition);
        text-decoration: none;
    }
    
    .ng-wa-float:hover,
    .ng-wa-float:focus-visible {
        background: #047857;
        color: #FFFFFF;
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 8px 24px rgba(5, 150, 105, 0.5);
    }
    
    .ng-wa-float:focus-visible {
        outline: 3px solid rgba(5, 150, 105, 0.5);
        outline-offset: 2px;
    }
    
    .ng-wa-float svg {
        width: 28px;
        height: 28px;
    }
    
    /* ============================================
       RESPONSIVE ADJUSTMENTS
       ============================================ */
    
    @media (max-width: 767.98px) {
        .ng-hero-cta {
            flex-direction: column;
            width: 100%;
        }
        
        .ng-btn {
            width: 100%;
            justify-content: center;
        }
        
        .ng-hero-stats {
            gap: 24px;
        }
        
        .ng-stat-value {
            font-size: 1.75rem;
        }
        
        .ng-about-grid {
            gap: 32px;
        }
    }
    
    @media (max-width: 575.98px) {
        .ng-hero-visual {
            margin-top: 40px;
        }
        
        .ng-hero-image {
            max-width: 280px;
        }
    }
</style>
@endpush

@section('content')
<div class="nextgen-home">
    {{-- HERO SECTION --}}
    <section class="ng-hero">
        <div class="ng-hero-content">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-7">
                        <div class="ng-badge">
                            <svg class="ng-badge-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                            Pelatihan Skill Terbaik
                        </div>
                        
                        <h1 class="ng-hero-title">
                            Tingkatkan Skill,<br>
                            Bangun <span class="ng-hero-accent">Masa Depanmu</span>
                        </h1>
                        
                        <p class="ng-hero-lead">
                            Temukan berbagai pelatihan untuk mengembangkan keterampilan dan mempersiapkan langkah kariermu bersama NextGen Course.
                        </p>
                        
                        <div class="ng-hero-cta">
                            <a href="{{ route('kursus') }}" class="ng-btn ng-btn-primary">
                                Jelajahi Kursus
                                <svg class="ng-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            <a href="#" class="ng-btn ng-btn-secondary" data-bs-toggle="modal" data-bs-target="#modalWA">
                                Hubungi Kami
                            </a>
                        </div>
                        
                        <div class="ng-hero-stats">
                            <div class="ng-stat">
                                <span class="ng-stat-value">6+</span>
                                <span class="ng-stat-label">Pilihan Kursus</span>
                            </div>
                            <div class="ng-stat">
                                <span class="ng-stat-value">{{ $visitorCount ?? 0 }}</span>
                                <span class="ng-stat-label">Pengunjung</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-5">
                        <div class="ng-hero-visual">
                            <img src="{{ asset('img/logo1.png') }}" alt="NextGen Course" class="ng-hero-image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    {{-- ABOUT SECTION --}}
    <section class="ng-section">
        <div class="container">
            <div class="ng-section-header">
                <span class="ng-kicker">Tentang Kami</span>
                <h2 class="ng-section-title">Mengapa Memilih NextGen Course?</h2>
                <p class="ng-section-lead">
                    Kami hadir sebagai mitra terpercaya dalam perjalanan pengembangan keterampilan Anda, dengan pelatihan berkualitas yang dirancang untuk mempersiapkan masa depan profesional.
                </p>
            </div>
            
            <div class="ng-about-grid">
                <div class="ng-about-sidebar">
                    <div class="ng-vision-grid">
                        <div class="ng-vision-card">
                            <div class="ng-vision-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                            <h4>Visi</h4>
                            <p>Menjadi pusat pelatihan berkualitas yang melahirkan talenta profesional siap bersaing di era digital.</p>
                        </div>
                        
                        <div class="ng-vision-card">
                            <div class="ng-vision-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                            </div>
                            <h4>Misi</h4>
                            <p>Menciptakan lulusan profesional yang siap menghadapi tantangan masa depan dengan skill terkini dan mindset inovatif.</p>
                        </div>
                    </div>
                </div>
                
                <div class="ng-about-content">
                    <h3>Tempat Pelatihan Skill yang Berkualitas</h3>
                    <p>
                        NextGen Course adalah platform pelatihan yang fokus pada pengembangan keterampilan praktis dan relevan dengan kebutuhan industri saat ini. Kami menyediakan berbagai program kursus yang dirancang khusus untuk membantu Anda menguasai skill yang dibutuhkan di dunia kerja modern.
                    </p>
                    <p>
                        Dengan instruktur berpengalaman dan kurikulum yang selalu diperbarui, kami berkomitmen untuk memberikan pengalaman belajar terbaik yang akan membawa karier Anda ke level berikutnya. Bergabunglah dengan ribuan alumni kami yang telah sukses berkarier di berbagai bidang.
                    </p>
                    
                    <div class="ng-info-grid">
                        <div class="ng-info-card">
                            <div class="ng-info-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="ng-info-label">Alamat Kursus</div>
                                <div class="ng-info-value">Jl. Ambarawa</div>
                            </div>
                        </div>
                        
                        <div class="ng-info-card">
                            <div class="ng-info-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="ng-info-label">Jam Operasional</div>
                                <div class="ng-info-value">18.00 - 00.00</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    {{-- WHATSAPP FLOAT --}}
    <a href="https://wa.me/6287834989024?text=Halo,%20saya%20ingin%20mendaftar%20kursus" 
       target="_blank" 
       rel="noopener noreferrer"
       class="ng-wa-float" 
       aria-label="Hubungi kami via WhatsApp">
        <svg fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
    </a>
</div>
@endsection
