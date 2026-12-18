document.addEventListener("DOMContentLoaded", () => {
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const isFinePointer = window.matchMedia("(pointer: fine)").matches;

    /* ==========================
       0. MONS Pixel-Glitch Slice Loader
    ========================== */
    const loader = document.getElementById("ld");
    const markHeroReady = () => document.body.classList.add("hero-ready");

    if (loader) {
        if (prefersReducedMotion) {
            loader.remove();
            markHeroReady();
        } else {
            document.body.classList.add("is-loading");
            const strips = loader.querySelectorAll(".ld-strip");
            let started = false;

            const runSliceWipe = () => {
                if (started) return;
                started = true;

                // Bar finishes 0.8 -> 1 in 90ms
                loader.classList.add("is-ready");

                // T = ready + 90ms: fade word/bar and slide 10 strips sideways with random 0-170ms delay
                setTimeout(() => {
                    strips.forEach((strip) => {
                        strip.style.transitionDelay = `${Math.round(Math.random() * 170)}ms`;
                    });
                    loader.classList.add("is-wiping");
                    document.body.classList.remove("is-loading");
                    markHeroReady();
                }, 90);

                // T + 700ms: remove loader cleanly
                setTimeout(() => {
                    loader.remove();
                }, 700);
            };

            const minDelay = new Promise((res) => setTimeout(res, 450));
            const fontsReady = document.fonts ? document.fonts.ready : Promise.resolve();
            const failsafe = new Promise((res) => setTimeout(res, 2500));

            Promise.race([Promise.all([minDelay, fontsReady]), failsafe]).then(runSliceWipe);
        }
    } else {
        markHeroReady();
    }

    /* ==========================
       1. Scroll Progress & Navbar
    ========================== */
    const navbar = document.querySelector(".navbar");
    const scrollProgress = document.getElementById("scrollProgress");
    const parallaxEls = document.querySelectorAll("[data-parallax]");
    const coverSection = document.querySelector(".cover");

    let ticking = false;
    let pointerOffsetX = 0;
    let pointerOffsetY = 0;

    function updateScrollEffects() {
        const scrollY = window.scrollY || window.pageYOffset;

        if (navbar) {
            navbar.classList.toggle("scrolled", scrollY > 50);
        }

        if (scrollProgress) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? Math.min(Math.max(scrollY / docHeight, 0), 1) : 0;
            scrollProgress.style.transform = `scaleX(${progress})`;
        }

        if (!prefersReducedMotion && parallaxEls.length && coverSection) {
            const coverHeight = coverSection.offsetHeight;
            if (scrollY <= coverHeight + 120) {
                parallaxEls.forEach((el) => {
                    const speed = parseFloat(el.dataset.parallax) || 0;
                    const offset = scrollY * speed;
                    if (el.classList.contains("cover-title")) {
                        const px = pointerOffsetX * -18;
                        const py = pointerOffsetY * -10;
                        el.style.transform = `translate(calc(-50% + ${px}px), calc(-50% + ${offset + py}px))`;
                    } else if (el.classList.contains("cover-model")) {
                        const px = pointerOffsetX * 14;
                        const py = pointerOffsetY * 6;
                        el.style.transform = `translate(calc(-50% + ${px}px), ${offset + py}px)`;
                    } else {
                        el.style.transform = `translate3d(0, ${offset}px, 0)`;
                    }
                });
            }
        }

        ticking = false;
    }

    window.addEventListener("scroll", () => {
        if (!ticking) {
            window.requestAnimationFrame(updateScrollEffects);
            ticking = true;
        }
    }, { passive: true });

    if (coverSection && isFinePointer && !prefersReducedMotion) {
        coverSection.addEventListener("mousemove", (e) => {
            const rect = coverSection.getBoundingClientRect();
            pointerOffsetX = (e.clientX - rect.left) / rect.width - 0.5;
            pointerOffsetY = (e.clientY - rect.top) / rect.height - 0.5;
            if (!ticking) {
                window.requestAnimationFrame(updateScrollEffects);
                ticking = true;
            }
        });

        coverSection.addEventListener("mouseleave", () => {
            pointerOffsetX = 0;
            pointerOffsetY = 0;
            window.requestAnimationFrame(updateScrollEffects);
        });
    }

    updateScrollEffects();

    /* ==========================
       2. Active Nav Link Spy & Mobile Auto-Close
    ========================== */
    const navLinks = document.querySelectorAll(".nav-link[data-section]");
    const sections = Array.from(navLinks)
        .map((link) => document.getElementById(link.dataset.section))
        .filter(Boolean);

    if (sections.length) {
        const navObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const id = entry.target.id;
                        navLinks.forEach((link) => {
                            link.classList.toggle("active", link.dataset.section === id);
                        });
                    }
                });
            },
            { rootMargin: "-40% 0px -45% 0px", threshold: 0.05 }
        );

        sections.forEach((section) => navObserver.observe(section));
    }

    const menuEl = document.getElementById("menu");
    if (menuEl && typeof bootstrap !== "undefined") {
        navLinks.forEach((link) => {
            link.addEventListener("click", () => {
                if (menuEl.classList.contains("show")) {
                    const collapse = bootstrap.Collapse.getOrCreateInstance(menuEl);
                    collapse.hide();
                }
            });
        });
    }

    /* ==========================
       3. Staggered Scroll Reveals
    ========================== */
    const revealTargets = document.querySelectorAll(".motion-reveal");

    if (prefersReducedMotion) {
        revealTargets.forEach((el) => el.classList.add("is-visible"));
    } else if (revealTargets.length) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const delay = Math.min(parseInt(el.dataset.delay, 10) || 0, 450);
                        el.style.transitionDelay = `${delay}ms`;
                        el.classList.add("is-visible");
                        observer.unobserve(el);
                    }
                });
            },
            { threshold: 0.14, rootMargin: "0px 0px -40px 0px" }
        );

        revealTargets.forEach((el) => revealObserver.observe(el));
    }

    /* ==========================
       4. Count-Up Numbers
    ========================== */
    const counters = document.querySelectorAll(".count-up");
    if (counters.length && !prefersReducedMotion) {
        const countObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const target = parseInt(el.dataset.target, 10);
                    if (isNaN(target)) return;

                    const duration = 900;
                    const startTime = performance.now();

                    function step(now) {
                        const elapsed = now - startTime;
                        const t = Math.min(elapsed / duration, 1);
                        const eased = 1 - Math.pow(1 - t, 3);
                        el.textContent = Math.max(1, Math.round(eased * target));
                        if (t < 1) {
                            requestAnimationFrame(step);
                        } else {
                            el.textContent = target;
                        }
                    }

                    requestAnimationFrame(step);
                    observer.unobserve(el);
                });
            },
            { threshold: 0.4 }
        );

        counters.forEach((el) => countObserver.observe(el));
    }

    /* ==========================
       5. Bouncy Rubber-Band Headings
    ========================== */
    if (!prefersReducedMotion) {
        document.querySelectorAll(".bouncy-text").forEach((el) => {
            const text = el.textContent;
            el.textContent = "";
            Array.from(text).forEach((ch) => {
                const span = document.createElement("span");
                span.className = "b-char";
                span.textContent = ch === " " ? "\u00A0" : ch;
                if (ch !== " ") {
                    span.addEventListener("mouseenter", () => {
                        span.classList.remove("is-bouncing");
                        void span.offsetWidth;
                        span.classList.add("is-bouncing");
                    });
                    span.addEventListener("animationend", () => {
                        span.classList.remove("is-bouncing");
                    });
                }
                el.appendChild(span);
            });
        });
    }

    /* ==========================
       6. Custom Interactive Cursor
    ========================== */
    const cursorDot = document.querySelector(".cursor-dot");
    const cursorRing = document.querySelector(".cursor-ring");
    const cursorLabel = document.querySelector(".cursor-label");

    if (isFinePointer && !prefersReducedMotion && cursorDot && cursorRing) {
        document.body.classList.add("has-custom-cursor");

        let mouseX = -100;
        let mouseY = -100;
        let ringX = -100;
        let ringY = -100;

        window.addEventListener("mousemove", (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursorDot.style.transform = `translate3d(${mouseX - 4}px, ${mouseY - 4}px, 0)`;
        });

        function animateCursor() {
            ringX += (mouseX - ringX) * 0.18;
            ringY += (mouseY - ringY) * 0.18;
            const halfW = cursorRing.offsetWidth / 2;
            const halfH = cursorRing.offsetHeight / 2;
            cursorRing.style.transform = `translate3d(${ringX - halfW}px, ${ringY - halfH}px, 0)`;
            requestAnimationFrame(animateCursor);
        }
        requestAnimationFrame(animateCursor);

        window.addEventListener("mousedown", () => cursorRing.classList.add("is-pressed"));
        window.addEventListener("mouseup", () => cursorRing.classList.remove("is-pressed"));

        const setCursorState = (label) => {
            if (label) {
                if (cursorLabel) cursorLabel.textContent = label;
                cursorRing.classList.add("is-label");
                cursorRing.classList.remove("is-hover");
                cursorDot.style.opacity = "0";
            } else {
                cursorRing.classList.add("is-hover");
                cursorRing.classList.remove("is-label");
                cursorDot.style.opacity = "1";
            }
        };

        const resetCursor = () => {
            cursorRing.classList.remove("is-hover", "is-label");
            if (cursorLabel) cursorLabel.textContent = "";
            cursorDot.style.opacity = "1";
        };

        document.querySelectorAll(".center-card, .chateau-tilt-stage").forEach((el) => {
            el.addEventListener("mouseenter", () => setCursorState("VIEW"));
            el.addEventListener("mouseleave", resetCursor);
        });

        document.querySelectorAll(".contact-item").forEach((el) => {
            el.addEventListener("mouseenter", () => setCursorState("OPEN"));
            el.addEventListener("mouseleave", resetCursor);
        });

        document.querySelectorAll("a, button, .side-card, .tech-chip").forEach((el) => {
            if (el.closest(".center-card") || el.classList.contains("chateau-tilt-stage") || el.classList.contains("contact-item")) return;
            el.addEventListener("mouseenter", () => setCursorState(null));
            el.addEventListener("mouseleave", resetCursor);
        });
    }

    /* ==========================
       7. Click Spark Burst
    ========================== */
    if (!prefersReducedMotion) {
        const sparkColors = ["#ff2d2d", "#ff6b6b", "#ffffff", "#ff9999"];
        window.addEventListener("click", (e) => {
            const count = 7;
            for (let i = 0; i < count; i++) {
                const spark = document.createElement("span");
                spark.className = "click-spark";
                spark.style.background = sparkColors[i % sparkColors.length];
                document.body.appendChild(spark);

                const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.4;
                const dist = 22 + Math.random() * 26;
                const dx = Math.cos(angle) * dist;
                const dy = Math.sin(angle) * dist;

                const anim = spark.animate(
                    [
                        { transform: `translate3d(${e.clientX}px, ${e.clientY}px, 0) scale(1)`, opacity: 1 },
                        { transform: `translate3d(${e.clientX + dx}px, ${e.clientY + dy}px, 0) scale(0)`, opacity: 0 }
                    ],
                    { duration: 420, easing: "cubic-bezier(0.22, 1, 0.36, 1)" }
                );
                anim.onfinish = () => spark.remove();
            }
        });
    }

    /* ==========================
       8. Spotlight, 3D Tilt & Magnetic
    ========================== */
    if (isFinePointer && !prefersReducedMotion) {
        document.querySelectorAll(".spotlight-card").forEach((card) => {
            card.addEventListener("mousemove", (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty("--mx", `${e.clientX - rect.left}px`);
                card.style.setProperty("--my", `${e.clientY - rect.top}px`);
            });
        });

        document.querySelectorAll(".tilt-card").forEach((card) => {
            card.addEventListener("mousemove", (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `rotateY(${x * 9}deg) rotateX(${-y * 7}deg) scale(1.02)`;
            });

            card.addEventListener("mouseleave", () => {
                card.style.transform = "";
            });
        });

        document.querySelectorAll(".magnetic").forEach((btn) => {
            btn.addEventListener("mousemove", (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.18;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
                btn.style.transform = `translate3d(${dx}px, ${dy}px, 0)`;
            });

            btn.addEventListener("mouseleave", () => {
                btn.style.transform = "";
            });
        });
    }

    /* ==========================
       9. CHÂTEAU Luxury Project Showcase
    ========================== */
    const chateauSection = document.getElementById("project");
    if (chateauSection && chateauSection.classList.contains("chateau-showcase")) {
        const WORLDS = {
            white: "radial-gradient(circle at center, #FFF8EC 0%, #F4E8D0 45%, #B89D6A 100%)",
            dark: "radial-gradient(circle at center, #6B4423 0%, #2A1810 50%, #080403 100%)",
            silk: "radial-gradient(circle at center, #3B82F6 0%, #172554 45%, #020617 100%)",
            pista: "radial-gradient(circle at center, #CDE8B5 0%, #567A36 45%, #13200B 100%)",
            crimson: "radial-gradient(circle at center, #991B1B 0%, #450A0A 48%, #090202 100%)"
        };

        const gradA = document.getElementById("chateauGradA");
        const gradB = document.getElementById("chateauGradB");
        const particleWrap = document.getElementById("chateauParticles");
        const rail = document.getElementById("chateauRail");
        const railDots = rail ? rail.querySelectorAll(".chateau-rail-dot") : [];
        const slides = chateauSection.querySelectorAll(".chateau-slide");

        let useA = true;
        let currentWorld = "";
        let activeTheme = "dark";
        let inChateauSection = false;

        // Generate 25 floating particles
        const particles = [];
        if (particleWrap && !prefersReducedMotion) {
            for (let i = 0; i < 25; i++) {
                const p = document.createElement("span");
                p.className = "chateau-particle";
                const size = (2 + Math.random() * 4).toFixed(1);
                p.style.width = `${size}px`;
                p.style.height = `${size}px`;
                p.style.left = `${(Math.random() * 100).toFixed(2)}%`;
                p.style.top = `${(Math.random() * 100).toFixed(2)}%`;
                p.style.setProperty("--dur", `${(15 + Math.random() * 15).toFixed(1)}s`);
                p.style.setProperty("--delay", `${(-Math.random() * 15).toFixed(1)}s`);
                p.style.setProperty("--tx", `${((Math.random() - 0.5) * 70).toFixed(0)}px`);
                p.style.setProperty("--ty", `${(-30 - Math.random() * 65).toFixed(0)}px`);
                particleWrap.appendChild(p);
                particles.push(p);
            }
        }

        function syncNavbarTheme() {
            if (!navbar) return;
            if (inChateauSection) {
                navbar.classList.add("navbar-chateau-active");
                navbar.classList.toggle("navbar-chateau-light", activeTheme === "light");
            } else {
                navbar.classList.remove("navbar-chateau-active", "navbar-chateau-light");
            }
        }

        function setWorld(world, theme, particleColor, index) {
            activeTheme = theme || "dark";
            chateauSection.dataset.world = world;
            chateauSection.dataset.theme = activeTheme;

            if (world !== currentWorld && gradA && gradB) {
                const bg = WORLDS[world] || WORLDS.dark;
                const incoming = useA ? gradB : gradA;
                const outgoing = useA ? gradA : gradB;
                incoming.style.background = bg;
                incoming.classList.add("is-active");
                outgoing.classList.remove("is-active");
                useA = !useA;
                currentWorld = world;
            }

            if (particleColor) {
                particles.forEach((p) => {
                    p.style.backgroundColor = particleColor;
                });
            }

            if (rail) {
                rail.classList.toggle("theme-light", activeTheme === "light");
                railDots.forEach((dot, i) => {
                    dot.classList.toggle("is-active", i === index);
                });
            }

            syncNavbarTheme();
        }

        // Initialize first world
        if (slides.length) {
            const first = slides[0];
            if (gradA) gradA.style.background = WORLDS[first.dataset.world] || WORLDS.dark;
            currentWorld = first.dataset.world || "dark";
            setWorld(first.dataset.world, first.dataset.theme, first.dataset.particle, 0);
        }

        // Section visibility observer for rail + dynamic navbar
        const sectionObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    inChateauSection = entry.isIntersecting;
                    if (rail) rail.classList.toggle("is-visible", inChateauSection);
                    syncNavbarTheme();
                });
            },
            { threshold: 0.04 }
        );
        sectionObserver.observe(chateauSection);

        // Slide observer (once: false so animations re-trigger on scroll up/down!)
        const slideObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    const slide = entry.target;
                    if (entry.isIntersecting) {
                        slide.classList.add("is-inview");
                        if (entry.intersectionRatio >= 0.42) {
                            const idx = parseInt(slide.dataset.index, 10) || 0;
                            setWorld(slide.dataset.world, slide.dataset.theme, slide.dataset.particle, idx);
                        }
                    } else if (!prefersReducedMotion) {
                        slide.classList.remove("is-inview");
                    }
                });
            },
            { threshold: [0.15, 0.45, 0.7] }
        );

        slides.forEach((slide) => {
            if (prefersReducedMotion) slide.classList.add("is-inview");
            slideObserver.observe(slide);
        });

        // Rail dot click jump
        railDots.forEach((dot) => {
            dot.addEventListener("click", () => {
                const idx = dot.dataset.slideIndex;
                const targetSlide = document.getElementById(`project-slide-${idx}`);
                if (targetSlide) {
                    targetSlide.scrollIntoView({ behavior: "smooth", block: "start" });
                }
            });
        });

        // 3D Mouse Parallax (rotateX ±15deg, rotateY ±15deg with spring lerp)
        if (isFinePointer && !prefersReducedMotion) {
            slides.forEach((slide) => {
                const stage = slide.querySelector(".chateau-tilt-stage");
                if (!stage) return;

                let targetRX = 0;
                let targetRY = 0;
                let curRX = 0;
                let curRY = 0;
                let rafId = null;

                function tickTilt() {
                    curRX += (targetRX - curRX) * 0.12;
                    curRY += (targetRY - curRY) * 0.12;
                    stage.style.transform = `rotateX(${curRX.toFixed(2)}deg) rotateY(${curRY.toFixed(2)}deg)`;
                    if (Math.abs(targetRX - curRX) > 0.04 || Math.abs(targetRY - curRY) > 0.04) {
                        rafId = requestAnimationFrame(tickTilt);
                    } else {
                        rafId = null;
                    }
                }

                slide.addEventListener("mousemove", (e) => {
                    const rect = slide.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    const ny = (e.clientY - rect.top) / rect.height - 0.5;
                    targetRY = nx * 24;
                    targetRX = -ny * 20;
                    if (!rafId) rafId = requestAnimationFrame(tickTilt);
                });

                slide.addEventListener("mouseleave", () => {
                    targetRX = 0;
                    targetRY = 0;
                    if (!rafId) rafId = requestAnimationFrame(tickTilt);
                });
            });
        }
    }

    /* ==========================
       10. Particles.js (Guarded)
    ========================== */
    const particlesEl = document.getElementById("particles-js");
    const isMobileViewport = window.innerWidth <= 768;
    if (particlesEl && typeof particlesJS === "function" && !prefersReducedMotion) {
        particlesJS("particles-js", {
            particles: {
                number: { value: isMobileViewport ? 22 : 48, density: { enable: true, value_area: 900 } },
                color: { value: "#ff2d2d" },
                shape: { type: "circle" },
                opacity: { value: 0.45, random: true },
                size: { value: 2.5, random: true },
                line_linked: {
                    enable: true,
                    distance: isMobileViewport ? 110 : 140,
                    color: "#ff2d2d",
                    opacity: 0.18,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: isMobileViewport ? 1.0 : 1.4,
                    direction: "none",
                    out_mode: "out"
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: { enable: !isMobileViewport, mode: "grab" },
                    resize: true
                },
                modes: {
                    grab: { distance: 150, line_linked: { opacity: 0.42 } }
                }
            },
            retina_detect: true
        });
    }
});
