@php
$chateauProjects = [
    [
        'slug' => 'project-magang',
        'world' => 'dark',
        'theme' => 'dark',
        'watermark' => 'MAGANG',
        'title' => 'Project Magang',
        'subtitle' => "Pelatihan & Profil\nDinkominfo Surabaya.",
        'description' => "Website company profile dan manajemen pelatihan untuk BLC Surabaya.\nDilengkapi absensi pengunjung digital, booking jadwal pelatihan, dan dashboard laporan aktivitas harian.",
        'image' => 'images/projectblc1.png',
        'particle' => '#D4A574',
    ],
    [
        'slug' => 'Project-Kantin-UPNVJT',
        'world' => 'white',
        'theme' => 'light',
        'watermark' => 'KANTIN',
        'title' => 'Website Kantin UPNVJT',
        'subtitle' => "Digitalisasi Transaksi.\nE-Canteen Modern.",
        'description' => "Sistem pemesanan dan pengelolaan kantin UPN \"Veteran\" Jawa Timur dengan 3 role pengguna.\nMenghadirkan payment gateway, live chat, manajemen menu, serta laporan dan diagram penjualan.",
        'image' => 'images/kantincust.png',
        'particle' => '#9A7D4A',
    ],
    [
        'slug' => 'project-PKL',
        'world' => 'silk',
        'theme' => 'dark',
        'watermark' => 'CODING',
        'title' => 'Website Kampung Coding',
        'subtitle' => "Representasi Digital.\nManajemen Pelatihan.",
        'description' => "Website company profile untuk PT APIGS Indonesia Groups sebagai media informasi profesional.\nDilengkapi sistem pengelolaan kelas, pendaftaran peserta, dan manajemen testimoni pelatihan.",
        'image' => 'images/12.png',
        'particle' => '#93C5FD',
    ],
    [
        'slug' => 'project-SIE',
        'world' => 'pista',
        'theme' => 'light',
        'watermark' => 'DATA',
        'title' => 'Dashboard Tenaga Kerja',
        'subtitle' => "Visualisasi Data &\nAnalisis What-If.",
        'description' => "Sistem Informasi Eksekutif yang menyajikan analisis data tenaga kerja secara interaktif.\nDilengkapi fitur drill-down per indikator, wilayah, dan tahun untuk mendukung pengambilan keputusan.",
        'image' => 'images/SIE3.png',
        'particle' => '#365314',
    ],
    [
        'slug' => 'project-pakman',
        'world' => 'crimson',
        'theme' => 'dark',
        'watermark' => 'PAKMAN',
        'title' => 'Game Pakman',
        'subtitle' => "Arcade Klasik.\nTantangan Real-Time.",
        'description' => "Game arcade berbasis web bergaya Pac-Man dengan navigasi maze yang responsif.\nDilengkapi sistem skor, nyawa, collectible points, serta kecerdasan musuh AI yang dinamis.",
        'image' => 'images/pakman.png',
        'particle' => '#FCA5A5',
    ],
    [
        'slug' => 'project-UIUX',
        'world' => 'white',
        'theme' => 'light',
        'watermark' => 'UI / UX',
        'title' => 'Pelaporan Kerusakan Jalan',
        'subtitle' => "Desain Intuitif.\nLayanan Publik Cepat.",
        'description' => "Perancangan antarmuka sistem pengaduan kerusakan jalan yang ramah pengguna.\nMemudahkan warga mengirim laporan dan membantu petugas memverifikasi serta memantau urgensi.",
        'image' => 'images/uiux.png',
        'particle' => '#9A7D4A',
    ],
    [
        'slug' => 'project-SIP',
        'world' => 'dark',
        'theme' => 'dark',
        'watermark' => 'ORDER',
        'title' => 'Sistem Informasi Pemesanan',
        'subtitle' => "Pemesanan Terintegrasi.\nKasir Hingga Dapur.",
        'description' => "Platform pemesanan makanan online yang menghubungkan kasir, dapur, dan admin secara real-time.\nMempercepat alur pemenuhan pesanan sekaligus merapikan laporan transaksi harian.",
        'image' => 'images/SIPUtama.png',
        'particle' => '#E5C39C',
    ],
    [
        'slug' => 'project-aspx',
        'world' => 'silk',
        'theme' => 'dark',
        'watermark' => 'KASIR',
        'title' => 'Kasir Surabaya Festival',
        'subtitle' => "Transaksi Tiket.\nCepat & Terstruktur.",
        'description' => "Aplikasi kasir tiket wahana berbasis ASP.NET Web Forms, VB.NET, dan MySQL.\nMengelola data pelanggan, tiket wahana, transaksi kasir, hingga rekap laporan penjualan.",
        'image' => 'images/homeaspx.png',
        'particle' => '#BFDBFE',
    ],
    [
        'slug' => 'project-datmin',
        'world' => 'pista',
        'theme' => 'light',
        'watermark' => 'MINING',
        'title' => 'Data Mining',
        'subtitle' => "Analisis Opini Publik.\nMachine Learning.",
        'description' => "Eksplorasi dan klasifikasi opini publik menggunakan Python, web scraping, EDA, dan Word Cloud.\nMembandingkan 5 model Machine Learning untuk menemukan akurasi klasifikasi terbaik.",
        'image' => 'images/model.png',
        'particle' => '#365314',
    ],
];
@endphp

<section class="chateau-showcase" id="project" data-world="dark" data-theme="dark">

    {{-- Sticky Global Background World + 25 Floating Particles --}}
    <div class="chateau-backdrop" id="chateauBackdrop" aria-hidden="true">
        <div class="chateau-gradient-layer is-active" id="chateauGradA"></div>
        <div class="chateau-gradient-layer" id="chateauGradB"></div>
        <div class="chateau-particles" id="chateauParticles"></div>
    </div>

    {{-- Sticky Right-Side Chapter Rail --}}
    <nav class="chateau-rail" id="chateauRail" aria-label="Navigasi project">
        @foreach ($chateauProjects as $idx => $p)
            <button
                type="button"
                class="chateau-rail-dot {{ $idx === 0 ? 'is-active' : '' }}"
                data-slide-index="{{ $idx }}"
                aria-label="Ke project {{ $p['title'] }}"
                title="{{ $p['title'] }}"
            >
                <span class="rail-num">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="rail-pip"></span>
            </button>
        @endforeach
    </nav>

    {{-- Full-Screen Scroll-Snap Project Worlds --}}
    <div class="chateau-slides">
        @foreach ($chateauProjects as $idx => $p)
            <article
                class="chateau-slide theme-{{ $p['theme'] }}"
                id="project-slide-{{ $idx }}"
                data-index="{{ $idx }}"
                data-world="{{ $p['world'] }}"
                data-theme="{{ $p['theme'] }}"
                data-particle="{{ $p['particle'] }}"
            >
                {{-- Layer 1: Massive Serif Watermark --}}
                <div class="chateau-watermark" aria-hidden="true">
                    {{ $p['watermark'] }}
                </div>

                <div class="chateau-inner">
                    {{-- Layer 2: Left Floating 3D Parallax Visual --}}
                    <div class="chateau-visual-col">
                        <div class="chateau-visual-entrance">
                            <div class="chateau-float-wrap">
                                <a
                                    href="{{ route('project.detail', $p['slug']) }}"
                                    class="chateau-tilt-stage"
                                    aria-label="Lihat detail {{ $p['title'] }}"
                                >
                                    <img
                                        src="{{ asset($p['image']) }}"
                                        alt="{{ $p['title'] }}"
                                        loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                    >
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Layer 3: Right Editorial Typography Block --}}
                    <div class="chateau-copy-col">
                        <div class="chateau-copy-entrance">
                            <div class="chateau-index">
                                {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($chateauProjects), 2, '0', STR_PAD_LEFT) }} &middot; {{ $p['title'] }}
                            </div>

                            <h2 class="chateau-subtitle">{!! nl2br(e($p['subtitle'])) !!}</h2>

                            <p class="chateau-desc">{!! nl2br(e($p['description'])) !!}</p>

                            <a href="{{ route('project.detail', $p['slug']) }}" class="chateau-detail-link magnetic">
                                <span>Lihat Detail Project</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

</section>
