/* ==============================================
   HIMTI UNDIRA — site.js
   Effects: particles · typewriter · counter
            scroll-reveal · scroll-spy
            magnetic button · nav pill
            parallax hero · lightbox · form
============================================== */

/* ── 1. NAVBAR scroll state ── */
const header     = document.querySelector('.site-header');
const menuToggle = document.getElementById('menuToggle');
const navMenu    = document.getElementById('navMenu');
const navLinks   = document.querySelectorAll('.nav-link');

window.addEventListener('scroll', () => {
    header?.classList.toggle('scrolled', window.scrollY > 10);
}, { passive: true });

if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', () => {
        const isOpen = navMenu.classList.toggle('active');
        menuToggle.setAttribute('aria-expanded', isOpen);
        menuToggle.innerHTML = isOpen
            ? '<i class="fa-solid fa-xmark"></i>'
            : '<i class="fa-solid fa-bars"></i>';
    });
    navLinks.forEach(link => link.addEventListener('click', () => {
        navMenu.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
    }));
}

/* ── 2. NAV SLIDING PILL ── */
function initNavPill() {
    if (window.innerWidth <= 800) return;
    let pill = document.querySelector('.nav-pill');
    if (!pill) {
        pill = document.createElement('div');
        pill.className = 'nav-pill';
        navMenu?.appendChild(pill);
    }
    function movePill(el) {
        if (!el || !navMenu) return;
        const menuRect   = navMenu.getBoundingClientRect();
        const rect       = el.getBoundingClientRect();
        pill.style.left  = (rect.left   - menuRect.left) + 'px';
        pill.style.width = rect.width + 'px';
        pill.style.top   = (rect.top    - menuRect.top)  + 'px';
        pill.style.height= rect.height  + 'px';
    }
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', () => movePill(link));
        link.addEventListener('focus',      () => movePill(link));
    });
    navMenu?.addEventListener('mouseleave', () => { pill.style.width = '0'; });
}
initNavPill();

/* ── 3. SCROLL SPY ── */
const sections = document.querySelectorAll('section[id]');
if (sections.length) {
    const spyObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + id));
            }
        });
    }, { rootMargin: '-45% 0px -45% 0px' });
    sections.forEach(s => spyObserver.observe(s));
}

/* ── 4. SCROLL REVEAL ── */
const revealEls = document.querySelectorAll('.reveal');
if (revealEls.length) {
    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => revealObserver.observe(el));
}

/* ── 5. PARALLAX HERO ── */
const heroSection = document.querySelector('.hero');
if (heroSection) {
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        if (y < window.innerHeight) {
            heroSection.style.backgroundPositionY = `calc(50% + ${y * 0.3}px)`;
        }
    }, { passive: true });
}

/* ── 6. PARTICLE NETWORK ── */
(function initParticles() {
    const canvas = document.getElementById('particle-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let W, H, particles;
    const COUNT = 55, MAX_DIST = 130;

    function resize() {
        W = canvas.width  = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }

    function mkParticle() {
        return {
            x:  Math.random() * W,
            y:  Math.random() * H,
            vx: (Math.random() - .5) * .55,
            vy: (Math.random() - .5) * .55,
            r:  Math.random() * 1.8 + .8,
        };
    }

    function init() {
        resize();
        particles = Array.from({ length: COUNT }, mkParticle);
    }

    function draw() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => {
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > W) p.vx *= -1;
            if (p.y < 0 || p.y > H) p.vy *= -1;
        });
        for (let i = 0; i < COUNT; i++) {
            for (let j = i + 1; j < COUNT; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const d  = Math.sqrt(dx * dx + dy * dy);
                if (d < MAX_DIST) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = `rgba(110,231,183,${1 - d / MAX_DIST})`;
                    ctx.lineWidth   = .5;
                    ctx.stroke();
                }
            }
        }
        particles.forEach(p => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(110,231,183,.7)';
            ctx.fill();
        });
        requestAnimationFrame(draw);
    }

    init();
    draw();
    window.addEventListener('resize', init, { passive: true });
})();

/* ── 7. TYPEWRITER ── */
(function initTypewriter() {
    const el = document.getElementById('typewriter');
    if (!el) return;
    const phrases = [
        'Berkarya & Berkembang.',
        'Berkolaborasi.',
        'Berinovasi.',
        'Membangun Teknologi.',
    ];
    let pi = 0, ci = 0, deleting = false;
    const SPEED_TYPE = 70, SPEED_DEL = 40, PAUSE = 1800;

    function tick() {
        const phrase = phrases[pi];
        if (!deleting) {
            el.textContent = phrase.slice(0, ++ci);
            if (ci === phrase.length) {
                deleting = true;
                return setTimeout(tick, PAUSE);
            }
        } else {
            el.textContent = phrase.slice(0, --ci);
            if (ci === 0) {
                deleting = false;
                pi = (pi + 1) % phrases.length;
            }
        }
        setTimeout(tick, deleting ? SPEED_DEL : SPEED_TYPE);
    }
    setTimeout(tick, 900);
})();

/* ── 8. NUMBER COUNTER ── */
(function initCounters() {
    const counters = document.querySelectorAll('.counter');
    if (!counters.length) return;

    const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el     = entry.target;
            const target = parseInt(el.dataset.target, 10);
            const suffix = el.dataset.suffix || '';
            let start    = 0;
            const dur    = 1600;

            function step(timestamp) {
                if (!start) start = timestamp;
                const prog = Math.min((timestamp - start) / dur, 1);
                const ease = 1 - Math.pow(1 - prog, 3); // ease-out cubic
                el.textContent = Math.round(ease * target) + suffix;
                if (prog < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
            obs.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach(c => obs.observe(c));
})();

/* ── 9. MAGNETIC BUTTONS ── */
document.querySelectorAll('.magnetic').forEach(btn => {
    btn.addEventListener('mousemove', e => {
        const rect = btn.getBoundingClientRect();
        const dx   = (e.clientX - rect.left - rect.width  / 2) * 0.28;
        const dy   = (e.clientY - rect.top  - rect.height / 2) * 0.28;
        btn.style.transform = `translate(${dx}px, ${dy}px)`;
    });
    btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
    });
});

/* ── 10. LIGHTBOX ── */
const lightbox      = document.getElementById('lightbox');
const lightboxImg   = document.getElementById('lightbox-img');
const lightboxClose = document.getElementById('lightbox-close');

document.querySelectorAll('.gallery-grid figure').forEach(fig => {
    fig.addEventListener('click', () => {
        const src = fig.dataset.src || fig.querySelector('img')?.src;
        const alt = fig.querySelector('img')?.alt || '';
        if (!src || !lightbox) return;
        lightboxImg.src = src;
        lightboxImg.alt = alt;
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
    });
});

function closeLightbox() {
    lightbox?.classList.remove('open');
    document.body.style.overflow = '';
    setTimeout(() => { if (lightboxImg) lightboxImg.src = ''; }, 350);
}
lightboxClose?.addEventListener('click', closeLightbox);
lightbox?.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });

/* ── 11. ASPIRASI FORM ── */
const form = document.querySelector('#aspiration-form');
form?.addEventListener('submit', async e => {
    e.preventDefault();
    const result = document.querySelector('#aspiration-result');
    const btn    = form.querySelector('button[type="submit"]');
    const data   = Object.fromEntries(new FormData(form).entries());
    data.status  = 'baru';
    data.read_at = null;

    const orig    = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
    btn.disabled  = true;
    result.textContent = '';
    result.style.color = '';

    try {
        const res = await fetch(window.HIMTI_CONFIG.supabaseUrl + '/rest/v1/aspirations', {
            method: 'POST',
            headers: {
                'apikey':        window.HIMTI_CONFIG.supabaseKey,
                'Authorization': 'Bearer ' + window.HIMTI_CONFIG.supabaseKey,
                'Content-Type':  'application/json',
                'Prefer':        'return=minimal',
            },
            body: JSON.stringify(data),
        });
        if (!res.ok) throw new Error('Aspirasi belum dapat dikirim. Periksa koneksi atau hubungi administrator.');
        form.reset();
        result.innerHTML = '<i class="fa-solid fa-circle-check"></i> Terima kasih! Aspirasi berhasil dikirim.';
    } catch (err) {
        result.style.color = '#c0392b';
        result.textContent = err.message;
    } finally {
        btn.innerHTML = orig;
        btn.disabled  = false;
    }
});
