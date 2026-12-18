<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project['title'] }} — Portofolio Rido Izril Qonata</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Playfair+Display:wght@700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="pdetail-page">
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
    <div class="noise-overlay" aria-hidden="true"></div>
    <div class="cursor-dot" aria-hidden="true"></div>
    <div class="cursor-ring" aria-hidden="true"><span class="cursor-label"></span></div>

    @include('partials.navbar')

<main>
    <section class="pdetail-hero">
        <span class="pdetail-watermark" aria-hidden="true">DETAIL</span>
        <div class="pdetail-glow" aria-hidden="true"></div>

        <div class="pdetail-hero-inner">
            <a href="{{ url('/#project') }}" class="pdetail-back motion-reveal" data-delay="0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                <span>Kembali ke Project</span>
            </a>

            <h1 class="pdetail-title motion-reveal bouncy-text" data-delay="70">{{ $project['title'] }}</h1>
            <p class="pdetail-subtitle motion-reveal" data-delay="130">{{ $project['subtitle'] }}</p>

            <div class="pdetail-meta-grid motion-reveal" data-delay="190">
                <div class="meta-card spotlight-card">
                    <span class="meta-label">Role</span>
                    <span class="meta-value">{{ $project['role'] }}</span>
                </div>
                <div class="meta-card spotlight-card">
                    <span class="meta-label">Durasi</span>
                    <span class="meta-value">{{ $project['duration'] }}</span>
                </div>
                <div class="meta-card spotlight-card">
                    <span class="meta-label">Status</span>
                    <span class="meta-value status-done">
                        <span class="status-dot"></span>
                        {{ $project['status'] }}
                    </span>
                </div>
            </div>

            @php
                $showcaseImages = $project['images'] ?? [];
                $imgCount = count($showcaseImages);
            @endphp

            @if ($imgCount > 0)
            <div class="pdetail-showcase motion-reveal motion-scale" data-delay="240">
                <div class="browser-frame" id="gallerySlider">
                    <div class="browser-topbar">
                        <div class="browser-dots" aria-hidden="true">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="browser-caption" id="activeSlideCaption">
                            {{ is_array($showcaseImages[0]) ? ($showcaseImages[0]['caption'] ?? $project['title']) : $project['title'] }}
                        </div>
                        <div class="browser-counter" id="slideCounter">
                            01 / {{ str_pad($imgCount, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div class="browser-stage">
                        @if ($imgCount > 1)
                        <button type="button" class="slider-arrow prev magnetic" id="gPrev" aria-label="Gambar sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        </button>
                        @endif

                        <div class="slider-viewport" id="sliderViewport">
                            <div class="slider-track" id="sliderTrack">
                                @foreach ($showcaseImages as $idx => $img)
                                    @php
                                        $src = is_array($img) ? ($img['src'] ?? '') : $img;
                                        $caption = is_array($img) ? ($img['caption'] ?? $project['title']) : $project['title'];
                                    @endphp
                                    <div class="slide" data-caption="{{ $caption }}" data-src="{{ asset($src) }}">
                                        <img src="{{ asset($src) }}" alt="{{ $caption }}" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                                        <button type="button" class="slide-zoom-btn" data-zoom-index="{{ $idx }}" aria-label="Perbesar gambar {{ $caption }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="15 3 21 3 21 9"/>
                                                <polyline points="9 21 3 21 3 15"/>
                                                <line x1="21" y1="3" x2="14" y2="10"/>
                                                <line x1="3" y1="21" x2="10" y2="14"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if ($imgCount > 1)
                        <button type="button" class="slider-arrow next magnetic" id="gNext" aria-label="Gambar berikutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                        @endif
                    </div>
                </div>

                @if ($imgCount > 1)
                <div class="pdetail-thumbs" id="sliderThumbs">
                    @foreach ($showcaseImages as $idx => $img)
                        @php
                            $src = is_array($img) ? ($img['src'] ?? '') : $img;
                            $caption = is_array($img) ? ($img['caption'] ?? 'Slide ' . ($idx + 1)) : 'Slide ' . ($idx + 1);
                        @endphp
                        <button type="button" class="pdetail-thumb {{ $idx === 0 ? 'active' : '' }}" data-thumb-index="{{ $idx }}" aria-label="Lihat {{ $caption }}">
                            <img src="{{ asset($src) }}" alt="{{ $caption }}" loading="lazy">
                            <span>{{ $caption }}</span>
                        </button>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
        </div>
    </section>

    <section class="pdetail-about">
        <div class="pdetail-about-inner">
            <div class="pdetail-about-text motion-reveal" data-delay="0">
                <h2 class="section-heading">Tentang Project</h2>

                @foreach ($project['description'] as $paragraph)
                    <p>{{ trim($paragraph) }}</p>
                @endforeach

                @if (!empty($project['tech_stack']))
                    <h3 class="pdetail-subheading">Tech Stack</h3>
                    <div class="tech-stack">
                        @foreach ($project['tech_stack'] as $tech)
                            <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="pdetail-side-card spotlight-card motion-reveal" data-delay="120">
                @if (!empty($project['features']))
                    <h3>Fitur Utama</h3>
                    <ul class="feature-list">
                        @foreach ($project['features'] as $feature)
                            <li>
                                <span class="feature-check">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if (!empty($project['source_url']))
                    <div class="pdetail-links">
                        <a href="{{ $project['source_url'] }}"
                           class="btn-more btn-block magnetic"
                           target="_blank"
                           rel="noopener noreferrer">
                            <span>Lihat Source Code</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="btn-icon">
                                <line x1="7" y1="17" x2="17" y2="7"/>
                                <polyline points="7 7 17 7 17 17"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    <section class="pdetail-nav-wrap">
        <div class="pdetail-nav">
            <a href="{{ route('project.detail', $prevProject['slug']) }}" class="pdetail-nav-card prev spotlight-card motion-reveal" data-delay="0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                <div>
                    <span>Project Sebelumnya</span>
                    <strong>{{ $prevProject['title'] }}</strong>
                </div>
            </a>

            <a href="{{ url('/#project') }}" class="pdetail-nav-all magnetic motion-reveal" data-delay="60">
                Semua Project
            </a>

            <a href="{{ route('project.detail', $nextProject['slug']) }}" class="pdetail-nav-card next spotlight-card motion-reveal" data-delay="120">
                <div>
                    <span>Project Berikutnya</span>
                    <strong>{{ $nextProject['title'] }}</strong>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="site-footer-inner">
        <span>&copy; {{ date('Y') }} Rido Izril Qonata</span>
        <span>Surabaya, Indonesia</span>
    </div>
</footer>

{{-- Lightbox Fullscreen Preview --}}
<div class="pdetail-lightbox" id="pdetailLightbox" aria-hidden="true" role="dialog" aria-label="Pratinjau gambar">
    <button type="button" class="lightbox-close" id="lbClose" aria-label="Tutup">&times;</button>
    <button type="button" class="lightbox-arrow prev" id="lbPrev" aria-label="Gambar sebelumnya">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <figure class="lightbox-figure">
        <img id="lbImg" src="" alt="">
        <figcaption id="lbCaption"></figcaption>
    </figure>
    <button type="button" class="lightbox-arrow next" id="lbNext" aria-label="Gambar berikutnya">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('sliderTrack');
    if (!track) return;

    const slides = Array.from(track.children);
    const total = slides.length;
    const prevBtn = document.getElementById('gPrev');
    const nextBtn = document.getElementById('gNext');
    const sliderEl = document.getElementById('gallerySlider');
    const viewport = document.getElementById('sliderViewport');
    const captionEl = document.getElementById('activeSlideCaption');
    const counterEl = document.getElementById('slideCounter');
    const thumbs = document.querySelectorAll('.pdetail-thumb');

    // Lightbox elements
    const lightbox = document.getElementById('pdetailLightbox');
    const lbImg = document.getElementById('lbImg');
    const lbCaption = document.getElementById('lbCaption');
    const lbClose = document.getElementById('lbClose');
    const lbPrev = document.getElementById('lbPrev');
    const lbNext = document.getElementById('lbNext');

    let current = 0;
    let autoplayTimer = null;

    function pad2(n) {
        return String(n).padStart(2, '0');
    }

    function updateSlide() {
        track.style.transform = `translate3d(-${current * 100}%, 0, 0)`;

        slides.forEach((slide, i) => {
            slide.classList.toggle('active-slide', i === current);
        });

        thumbs.forEach((thumb, i) => {
            thumb.classList.toggle('active', i === current);
            if (i === current) {
                thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        });

        const activeSlide = slides[current];
        if (captionEl && activeSlide) captionEl.textContent = activeSlide.dataset.caption || '';
        if (counterEl) counterEl.textContent = `${pad2(current + 1)} / ${pad2(total)}`;

        if (lightbox && lightbox.classList.contains('is-open') && activeSlide) {
            lbImg.src = activeSlide.dataset.src;
            lbImg.alt = activeSlide.dataset.caption || '';
            lbCaption.textContent = activeSlide.dataset.caption || '';
        }
    }

    function goTo(index) {
        current = (index + total) % total;
        updateSlide();
        restartAutoplay();
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    function stopAutoplay() {
        if (autoplayTimer) clearInterval(autoplayTimer);
    }

    function restartAutoplay() {
        stopAutoplay();
        if (total > 1) {
            autoplayTimer = setInterval(next, 5000);
        }
    }

    if (nextBtn) nextBtn.addEventListener('click', next);
    if (prevBtn) prevBtn.addEventListener('click', prev);

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            goTo(parseInt(thumb.dataset.thumbIndex, 10) || 0);
        });
    });

    if (sliderEl) {
        sliderEl.addEventListener('mouseenter', stopAutoplay);
        sliderEl.addEventListener('mouseleave', restartAutoplay);
    }

    // Touch swipe on mobile
    if (viewport && total > 1) {
        let startX = 0;
        viewport.addEventListener('touchstart', (e) => {
            startX = e.changedTouches[0].screenX;
        }, { passive: true });
        viewport.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - startX;
            if (Math.abs(diff) > 45) {
                diff < 0 ? next() : prev();
            }
        }, { passive: true });
    }

    // Lightbox logic
    function openLightbox(index) {
        if (!lightbox) return;
        current = index;
        updateSlide();
        stopAutoplay();
        const activeSlide = slides[current];
        lbImg.src = activeSlide.dataset.src;
        lbImg.alt = activeSlide.dataset.caption || '';
        lbCaption.textContent = activeSlide.dataset.caption || '';
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.classList.add('is-loading');
        if (lbPrev) lbPrev.style.display = total > 1 ? 'flex' : 'none';
        if (lbNext) lbNext.style.display = total > 1 ? 'flex' : 'none';
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('is-loading');
        restartAutoplay();
    }

    document.querySelectorAll('.slide-zoom-btn').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            openLightbox(parseInt(btn.dataset.zoomIndex, 10) || 0);
        });
    });

    slides.forEach((slide, idx) => {
        const img = slide.querySelector('img');
        if (img) {
            img.addEventListener('click', () => openLightbox(idx));
        }
    });

    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lbPrev) lbPrev.addEventListener('click', (e) => { e.stopPropagation(); prev(); });
    if (lbNext) lbNext.addEventListener('click', (e) => { e.stopPropagation(); next(); });
    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
    }

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
            closeLightbox();
        } else if (total > 1 && e.key === 'ArrowRight') {
            next();
        } else if (total > 1 && e.key === 'ArrowLeft') {
            prev();
        }
    });

    updateSlide();
    restartAutoplay();
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
