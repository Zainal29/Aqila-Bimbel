import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

const COLORS = ['#ff5a36', '#3346ff', '#c6f05a', '#ff7ccf', '#ffcf3d', '#00b88a'];
const NAMES = ['Kak Nisa', 'Kak Dimas', 'Kak Rara', 'Kak Bayu', 'Kak Sinta', 'Kak Fajar', 'Kak Putri', 'Kak Adi'];

const rnd = (i, k = 1) => (((Math.sin(i * 91.7 + k * 13.1) * 43758.5453) % 1) + 1) % 1;
const agentColor = (i) => COLORS[(i % 2 === 0 ? i / 2 : (i - 1) / 2 + 3) % COLORS.length];
const agentHtml = (i) =>
    `<span class="ripple"></span><svg viewBox="0 0 24 24" width="18" height="18"><path d="M4 2.5l15 8.2-6.6 1.6-3.1 6.9z"/></svg>${
        i % 2 === 0 && i / 2 < NAMES.length ? `<span class="tag">${NAMES[i / 2]}</span>` : ''
    }`;

function partsOf(root) {
    return [...root.querySelectorAll('[data-b]')]
        .filter((p) => p.closest('[data-scene]') === root)
        .map((p, i) => ({ p, o: p.dataset.o ? +p.dataset.o : 1000 + i }))
        .sort((a, b) => a.o - b.o)
        .map((x) => x.p);
}

function prepare(root) {
    partsOf(root).forEach((p) => {
        const k = p.dataset.b;
        if (k === 'type') gsap.set(p.querySelectorAll('.ch'), { opacity: 0 });
        else if (k === 'scan') gsap.set(p, { clipPath: 'inset(0 0 100% 0)' });
        else if (k === 'line') gsap.set(p, { scaleX: 0, transformOrigin: '0 50%' });
        else gsap.set(p, { opacity: 0 });
    });
}

function buildScene(root, o = {}) {
    const R = root.getBoundingClientRect();
    const W = R.width;
    const H = R.height;

    const box = (e) => {
        const r0 = e.style.rotate;
        e.style.rotate = '0deg';
        const r = e.getBoundingClientRect();
        e.style.rotate = r0;
        return { x: r.left - R.left, y: r.top - R.top, w: r.width, h: r.height };
    };

    const parts = partsOf(root);
    const boxes = parts.map(box);
    const chars = new Map(parts.map((p) => [p, [...p.querySelectorAll('.ch')].map((c) => ({ c, b: box(c) }))]));

    const layer = document.createElement('div');
    layer.className = 'bp bp-made';
    root.appendChild(layer);

    const make = (cls, html = '', c) => {
        const d = document.createElement('div');
        d.className = cls;
        d.innerHTML = html;
        if (c) d.style.setProperty('--c', c);
        layer.appendChild(d);
        return d;
    };

    const agents = o.agents ?? Array.from({ length: o.count ?? 8 }, (_, i) => make('agent', agentHtml(i), agentColor(i)));
    agents.forEach((a, i) => a.style.setProperty('--c', agentColor(i)));
    const N = agents.length;

    const uniq = (a) => a.map(Math.round).sort((x, y) => x - y).filter((v, i, s) => !i || v - s[i - 1] > 24);
    const ys = uniq(boxes.flatMap((b) => [b.y, b.y + b.h])).filter((y) => y > 8 && y < H - 8).slice(0, 8);
    const xs = uniq(boxes.flatMap((b) => [b.x, b.x + b.w])).filter((x) => x > 8 && x < W - 8).slice(0, 8);

    const hLines = ys.map((y, i) => {
        const l = make('guide h', '', agentColor(i));
        gsap.set(l, { y, width: W, scaleX: 0, transformOrigin: '0 50%' });
        return l;
    });
    const vLines = xs.map((x, i) => {
        const l = make('guide v', '', agentColor(i + 3));
        gsap.set(l, { x, height: H, scaleY: 0, transformOrigin: '50% 0' });
        return l;
    });
    const crosses = xs
        .flatMap((x, i) => ys.filter((_, j) => (i + j) % 3 === 0).map((y) => ({ x, y })))
        .slice(0, 12)
        .map(({ x, y }, i) => {
            const c = make('cross', '+', agentColor(i + 1));
            gsap.set(c, { x, y, opacity: 0, scale: 0.4 });
            return c;
        });

    const skel = parts.map((p, i) => {
        const b = boxes[i];
        const s = make('sk', `<span>${p.dataset.label || p.dataset.b} · ${Math.round(b.w)}×${Math.round(b.h)}</span>`, agentColor(i % N));
        gsap.set(s, { x: b.x, y: b.y, width: b.w, height: b.h, opacity: 0 });
        return s;
    });

    const scan = make('scanline');
    gsap.set(scan, { opacity: 0 });

    const edge = (i) => {
        const a = rnd(i) * Math.PI * 2;
        return {
            x: W / 2 + Math.cos(a) * W * 0.75,
            y: Math.min(H, window.innerHeight) / 2 + Math.sin(a) * Math.min(H, window.innerHeight) * 0.85,
        };
    };
    agents.forEach((a, i) => gsap.set(a, { ...edge(i), opacity: 1 }));

    const tl = gsap.timeline({
        onComplete: () => {
            layer.remove();
            o.onDone?.();
        },
    });

    const move = (i, p, t, d = 0.5, ease = 'power3.inOut') => {
        tl.to(agents[i], { x: p.x, duration: d, ease: 'power2.inOut' }, t);
        tl.to(agents[i], { y: p.y, duration: d, ease }, t);
    };
    const click = (i, t) => {
        const r = agents[i].querySelector('.ripple');
        if (r) tl.fromTo(r, { scale: 0.2, opacity: 0.8 }, { scale: 1, opacity: 0, duration: 0.45, ease: 'power2.out' }, t);
    };

    const st = o.status;
    const stText = st?.querySelector('.st-text');
    const stBar = st?.querySelector('.st-bar b');
    const layers = o.layers ?? Math.max(parts.length * 7, 14);
    const say = (s) => {
        if (stText) stText.textContent = s;
    };

    let T2 = 0.12;
    if (st) {
        tl.call(
            () => {
                st.classList.remove('ok');
                say(o.cluster ? 'Menyiapkan kelas…' : `Membangun ${o.label ?? ''} · 0/${layers} layers`);
            },
            undefined,
            0
        );
        tl.fromTo(st, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.4, ease: 'power3.out' }, 0);
    }

    if (o.cluster) {
        agents.forEach((_, i) =>
            move(i, { x: W / 2 + (rnd(i, 2) - 0.5) * 160, y: H * 0.46 + (rnd(i, 3) - 0.5) * 110 }, rnd(i, 4) * 0.22, 0.7, 'power3.out')
        );
        T2 = 0.85;
    }

    const every = o.every ?? 0.045;
    const fillEvery = o.fillEvery ?? 0.09;
    const T3 = T2 + 0.55 + Math.min(parts.length, 14) * every;

    const counter = { v: 0 };
    if (st) {
        tl.to(
            counter,
            {
                v: layers,
                duration: T3 - T2 + parts.length * fillEvery + 0.45,
                ease: 'power1.inOut',
                onUpdate: () => {
                    say(`${o.cluster ? `${N} mentor` : `Membangun ${o.label ?? ''}`} · ${Math.round(counter.v)}/${layers} layers`);
                    if (stBar) stBar.style.transform = `scaleX(${counter.v / layers})`;
                },
            },
            T2
        );
    }

    tl.to(hLines, { scaleX: 1, duration: 0.6, stagger: 0.04, ease: 'power3.inOut' }, T2);
    tl.to(vLines, { scaleY: 1, duration: 0.6, stagger: 0.04, ease: 'power3.inOut' }, T2 + 0.08);
    tl.to(crosses, { opacity: 1, scale: 1, duration: 0.28, stagger: 0.025, ease: 'back.out(3)' }, T2 + 0.35);

    parts.forEach((_, i) => {
        const a = i % N;
        const b = boxes[i];
        const t = T2 + i * every;
        move(a, { x: b.x, y: b.y }, t, 0.42);
        tl.fromTo(skel[i], { opacity: 0, clipPath: 'inset(0 100% 100% 0)' }, { opacity: 1, clipPath: 'inset(-26px -4px -4px -4px)', duration: 0.35, ease: 'power2.inOut' }, t + 0.42);
        move(a, { x: b.x + b.w, y: b.y + b.h }, t + 0.42, 0.35, 'power2.inOut');
    });

    parts.forEach((p, i) => {
        const a = (i + Math.ceil(N / 2)) % N;
        const b = boxes[i];
        const t = T3 + i * fillEvery;
        const k = p.dataset.b;

        if (k === 'type') {
            const cs = chars.get(p) ?? [];
            if (!cs.length) return;
            const step = Math.min(0.04, 0.5 / cs.length);
            move(a, { x: cs[0].b.x, y: cs[0].b.y + cs[0].b.h * 0.8 }, Math.max(0, t - 0.35), 0.35);
            cs.forEach(({ c, b: cb }, j) => {
                tl.set(c, { opacity: 1 }, t + j * step);
                tl.set(agents[a], { x: cb.x + cb.w + 2, y: cb.y + cb.h * 0.8 }, t + j * step);
            });
            tl.to(skel[i], { opacity: 0, duration: 0.25 }, t + cs.length * step);
        } else if (k === 'scan') {
            move(a, { x: b.x + b.w / 2, y: b.y }, Math.max(0, t - 0.35), 0.35);
            tl.set(scan, { x: b.x - b.w * 0.04, y: b.y, width: b.w * 1.08, opacity: 1, '--c': agentColor(a) }, t);
            tl.to(p, { clipPath: 'inset(0 0 0% 0)', duration: 0.8, ease: 'power2.inOut' }, t);
            tl.to(scan, { y: b.y + b.h, duration: 0.8, ease: 'power2.inOut' }, t);
            move(a, { x: b.x + b.w / 2, y: b.y + b.h * 0.92 }, t, 0.8, 'power2.inOut');
            tl.to(scan, { opacity: 0, duration: 0.22 }, t + 0.8);
            tl.to(skel[i], { opacity: 0, duration: 0.35 }, t + 0.55);
        } else if (k === 'pop') {
            move(a, { x: b.x + b.w * 0.7, y: b.y + b.h * 0.7 }, Math.max(0, t - 0.35), 0.35);
            click(a, t);
            tl.fromTo(p, { scale: 0, opacity: 1, rotate: -36 }, { scale: 1, rotate: 0, duration: 0.65, ease: 'back.out(2.2)', clearProps: 'transform' }, t);
            tl.to(skel[i], { opacity: 0, duration: 0.25 }, t + 0.15);
        } else if (k === 'count') {
            const n = p.matches('[data-n]') ? p : p.querySelector('[data-n]');
            const to = +(n?.dataset.n || 0);
            const c = { v: 0 };
            move(a, { x: b.x + b.w * 0.8, y: b.y + b.h * 0.4 }, Math.max(0, t - 0.35), 0.35);
            click(a, t);
            tl.to(p, { opacity: 1, duration: 0.28 }, t);
            if (n) {
                tl.to(
                    c,
                    {
                        v: to,
                        duration: 0.85,
                        ease: 'power2.out',
                        onUpdate: () => {
                            const v = Math.round(c.v);
                            n.textContent = String(v) + (n.dataset.suffix || '');
                        },
                    },
                    t
                );
            }
            tl.to(skel[i], { opacity: 0, duration: 0.25 }, t + 0.25);
        } else if (k === 'line') {
            move(a, { x: b.x, y: b.y + b.h / 2 }, Math.max(0, t - 0.35), 0.35);
            tl.to(p, { scaleX: 1, duration: 0.55, ease: 'power3.inOut' }, t);
            move(a, { x: b.x + b.w, y: b.y + b.h / 2 }, t, 0.55, 'power2.inOut');
            tl.to(skel[i], { opacity: 0, duration: 0.25 }, t + 0.25);
        } else {
            move(a, { x: b.x + b.w / 2, y: b.y + b.h / 2 }, Math.max(0, t - 0.35), 0.35);
            click(a, t);
            tl.fromTo(p, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.45, ease: 'power3.out', clearProps: 'transform' }, t);
            tl.to(skel[i], { opacity: 0, duration: 0.25 }, t + 0.2);
        }
    });

    const T4 = T3 + parts.length * fillEvery + 0.3;
    tl.to([...hLines, ...vLines], { opacity: 0, duration: 0.45, stagger: 0.015 }, T4);
    tl.to(crosses, { opacity: 0, scale: 0.4, duration: 0.25, stagger: 0.012 }, T4);
    agents.forEach((_, i) => move(i, edge(i + 7), T4 + 0.05 + rnd(i, 5) * 0.22, 0.65, 'power2.in'));
    tl.to(agents, { opacity: 0, duration: 0.25 }, T4 + 0.6);

    if (st) {
        tl.call(
            () => {
                say(o.cluster ? `Selesai dibangun dalam ${(T4 + 0.3).toFixed(1)}s · ${layers} layers` : `${o.label ?? ''} siap · ${layers} layers`);
                if (stBar) stBar.style.transform = 'scaleX(1)';
                st.classList.add('ok');
            },
            undefined,
            T4 + 0.15
        );
        tl.to(st, { opacity: 0, y: 12, duration: 0.4 }, T4 + 1.2);
    }

    return { tl, layer };
}

function initLanding() {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hero = document.getElementById('hero');
    const heroAgentsWrap = document.getElementById('hero-agents');
    const heroStatus = document.getElementById('hero-status');
    const heroReplay = document.getElementById('hero-replay');
    const secStatus = document.getElementById('sec-status');

    // 1. Hero Build
    if (hero && heroAgentsWrap) {
        heroAgentsWrap.innerHTML = Array.from({ length: 16 }, (_, i) => `<div class="agent">${agentHtml(i)}</div>`).join('');

        const runHeroBuild = () => {
            if (reduced) {
                hero.classList.remove('pre');
                hero.classList.add('is-done');
                heroReplay?.classList.add('on');
                return;
            }
            hero.classList.add('pre');
            hero.classList.remove('is-done');
            heroReplay?.classList.remove('on');
            prepare(hero);
            hero.classList.remove('pre');
            buildScene(hero, {
                agents: [...heroAgentsWrap.querySelectorAll('.agent')],
                cluster: true,
                status: heroStatus,
                layers: 168,
                every: 0.04,
                fillEvery: 0.1,
                onDone: () => {
                    hero.classList.add('is-done');
                    heroReplay?.classList.add('on');
                },
            });
        };

        document.fonts.ready.then(runHeroBuild);
        heroReplay?.addEventListener('click', runHeroBuild);
    }

    // 2. Smooth Scroll (Lenis) + Fixed Pill Nav
    let lenis = null;
    if (!reduced) {
        lenis = new Lenis({ lerp: 0.09 });
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((t) => lenis.raf(t * 1000));
        gsap.ticker.lagSmoothing(0);
    }

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href^="#"]');
        const id = a?.getAttribute('href');
        if (!a || !id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        if (lenis) lenis.scrollTo(target, { offset: -20, duration: 1.2 });
        else target.scrollIntoView({ behavior: 'smooth' });
    });

    const pillNav = document.getElementById('pill-nav');
    if (pillNav) {
        const togglePill = () => {
            const on = window.scrollY > window.innerHeight * 0.85;
            pillNav.classList.toggle('on', on);
            pillNav.setAttribute('aria-hidden', on ? 'false' : 'true');
            pillNav.querySelectorAll('a').forEach((a) => (a.tabIndex = on ? 0 : -1));
        };
        togglePill();
        window.addEventListener('scroll', togglePill, { passive: true });
    }

    // 3. Sliding Color Menu Highlight
    document.querySelectorAll('[data-menu]').forEach((menu) => {
        const hl = menu.querySelector('.menu-hl');
        const links = menu.querySelectorAll('a');
        links.forEach((a, k) => {
            a.addEventListener('pointerenter', () => {
                if (!hl) return;
                hl.style.setProperty('--x', `${a.offsetLeft}px`);
                hl.style.setProperty('--w', `${a.offsetWidth}px`);
                hl.style.background = `var(--c${[2, 1, 6, 4, 5][k % 5]})`;
                hl.classList.add('on');
                menu.classList.add('hot');
            });
        });
        menu.addEventListener('pointerleave', () => {
            hl?.classList.remove('on');
            menu.classList.remove('hot');
        });
    });

    // 4. Scroll-triggered Section Builds + Horizontal Process Track
    if (!reduced) {
        document.querySelectorAll('[data-scene]:not(#hero)').forEach((sec) => {
            prepare(sec);
            ScrollTrigger.create({
                trigger: sec,
                start: 'top 80%',
                once: true,
                onEnter: () => buildScene(sec, { count: 6, status: secStatus, label: sec.dataset.label || '' }),
            });
        });

        const processSec = document.getElementById('alur');
        const prTrack = document.getElementById('pr-track');
        const prBarFill = document.getElementById('pr-bar-fill');
        if (processSec && prTrack && window.innerWidth > 900) {
            const dist = Math.max(0, prTrack.scrollWidth - window.innerWidth + 80);
            if (dist > 40) {
                gsap.to(prTrack, {
                    x: -dist,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: processSec,
                        start: 'top top',
                        end: () => `+=${dist}`,
                        pin: true,
                        scrub: 0.6,
                        onUpdate: (self) => {
                            if (prBarFill) prBarFill.style.transform = `scaleX(${self.progress})`;
                        },
                    },
                });
            }
        }
    }

    // 5. Figma-Style Hover Selection Box ("Kamu")
    const youBox = document.getElementById('you-box');
    if (youBox && window.matchMedia('(pointer: fine)').matches) {
        let target = null;
        const place = (instant = false) => {
            if (!target) return;
            const r = target.getBoundingClientRect();
            const to = { x: r.left - 5, y: r.top - 5, width: r.width + 10, height: r.height + 10 };
            if (instant) gsap.set(youBox, to);
            else gsap.to(youBox, { ...to, duration: 0.25, ease: 'power3.out', overwrite: true });
            youBox.dataset.label = `${target.dataset.label} · ${Math.round(r.width)}×${Math.round(r.height)}`;
        };
        document.addEventListener('pointerover', (e) => {
            const t = e.target.closest('[data-label]');
            const ready = !document.querySelector('.hero:not(.is-done)') || !t?.closest('.hero');
            if (!t || !ready || t.closest('.bp')) {
                target = null;
                youBox.classList.remove('on');
                return;
            }
            const first = !youBox.classList.contains('on');
            target = t;
            place(first);
            youBox.classList.add('on');
        });
        document.documentElement.addEventListener('pointerleave', () => {
            target = null;
            youBox.classList.remove('on');
        });
        window.addEventListener('scroll', () => place(true), { passive: true });
    }

    // 6. Interactive 4-Step Live GPS Simulation
    const gpsStates = {
        1: { badge: '● Mentor Berangkat', eta: '15 menit', dist: '4,8 km', geo: 'Belum tiba', pct: 20 },
        2: { badge: '● Dalam Perjalanan', eta: '8 menit', dist: '2,4 km', geo: '< 200 m', pct: 55 },
        3: { badge: '✓ Tiba di Lokasi', eta: '0 menit', dist: '45 m', geo: 'Valid (< 200 m)', pct: 95 },
        4: { badge: '★ Sesi Berlangsung', eta: 'Selesai', dist: '0 m', geo: 'GPS Stream Berhenti', pct: 100 },
    };
    document.querySelectorAll('[data-gps-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const step = btn.dataset.gpsStep;
            const s = gpsStates[step];
            if (!s) return;
            document.querySelectorAll('[data-gps-step]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('gps-status-badge').textContent = s.badge;
            document.getElementById('gps-eta').textContent = s.eta;
            document.getElementById('gps-distance').textContent = s.dist;
            document.getElementById('gps-geofence').textContent = s.geo;
            document.getElementById('gps-step-text').textContent = `Progres Rute: ${s.pct}%`;
            document.getElementById('gps-progress-fill').style.width = `${s.pct}%`;
        });
    });

    // 7. Package Filter
    document.querySelectorAll('[data-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            document.querySelectorAll('[data-filter]').forEach((b) => b.setAttribute('aria-selected', 'false'));
            btn.setAttribute('aria-selected', 'true');
            document.querySelectorAll('#paket-grid .pkg-tile').forEach((card) => {
                const match = filter === 'ALL' || card.dataset.jenjang === filter || (filter === 'Online' && card.dataset.online === 'true');
                card.style.display = match ? 'flex' : 'none';
            });
        });
    });

    // 8. Booking Calculator Modal
    const modal = document.getElementById('booking-modal');
    let basePrice = 600000;
    let isReguler = false;
    let mode = 'HomeVisit';

    const updateModalPrice = () => {
        const adjustedBase = isReguler ? Math.round(basePrice * 0.75) : basePrice;
        const transport = mode === 'HomeVisit' ? 40000 : 0;
        const fmt = (n) => `Rp ${n.toLocaleString('id-ID')}`;
        document.getElementById('modal-base-price').textContent = fmt(adjustedBase);
        document.getElementById('modal-transport-price').textContent = fmt(transport);
        document.getElementById('modal-total-price').textContent = fmt(adjustedBase + transport);
    };

    document.querySelectorAll('.js-open-booking').forEach((btn) => {
        btn.addEventListener('click', () => {
            basePrice = +(btn.dataset.pkgPrice || 600000);
            document.getElementById('modal-pkg-title').textContent = btn.dataset.pkgTitle || 'Paket Belajar';
            updateModalPrice();
            modal?.classList.add('open');
        });
    });

    document.querySelectorAll('.modal-opt').forEach((btn) => {
        btn.addEventListener('click', () => {
            isReguler = btn.dataset.metode === 'Reguler';
            updateModalPrice();
        });
    });

    document.querySelectorAll('.modal-mode').forEach((btn) => {
        btn.addEventListener('click', () => {
            mode = btn.dataset.mode || 'HomeVisit';
            updateModalPrice();
        });
    });

    document.getElementById('modal-close-btn')?.addEventListener('click', () => modal?.classList.remove('open'));
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.remove('open');
    });

    // 9. Color-Shifting Testimonials
    const quotes = [
        {
            text: '“Fitur Live GPS-nya sangat menenangkan. Saya bisa tahu persis kapan Kak Rina berangkat dan tiba di rumah Pedurungan, ditambah laporan materi tiap selesai sesi.”',
            name: 'Ibu Ratna Sari',
            role: 'Orang Tua Siswa Kelas 5 SD · Pedurungan, Semarang',
            tone: 't1',
            bg: 'var(--c2)',
        },
        {
            text: '“Anak saya dari yang awalnya takut Matematika sekarang justru semangat menunggu sesi privat. Rapor PDF bulanannya sangat detail dan mudah dipahami.”',
            name: 'Bapak Hendra Wijaya',
            role: 'Orang Tua Siswa Kelas 8 SMP · Banyumanik, Semarang',
            tone: 't2',
            bg: 'var(--c4)',
        },
        {
            text: '“Pembayaran lewat Xendit praktis dan aman karena ada escrow 24 jam. Program Calistung-nya bikin si kecil lancar membaca sebelum masuk SD.”',
            name: 'Ibu Maya Kusuma',
            role: 'Orang Tua Siswa TK B · Tembalang, Semarang',
            tone: 't3',
            bg: 'var(--c3)',
        },
    ];
    let qIdx = 0;
    const renderQuote = () => {
        const q = quotes[qIdx];
        const tile = document.getElementById('q-tile');
        if (!tile) return;
        tile.className = `q-tile ${q.tone}`;
        tile.style.background = q.bg;
        document.getElementById('q-text').textContent = q.text;
        document.getElementById('q-who-name').textContent = q.name;
        document.getElementById('q-who-role').textContent = q.role;
        document.getElementById('q-count').textContent = `${String(qIdx + 1).padStart(2, '0')} / ${String(quotes.length).padStart(2, '0')}`;
    };
    document.getElementById('q-prev')?.addEventListener('click', () => {
        qIdx = (qIdx - 1 + quotes.length) % quotes.length;
        renderQuote();
    });
    document.getElementById('q-next')?.addEventListener('click', () => {
        qIdx = (qIdx + 1) % quotes.length;
        renderQuote();
    });

    // 10. Live Asia/Jakarta Clock
    const updateClock = () => {
        const el = document.getElementById('wib-clock');
        if (!el) return;
        el.textContent = `${new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit' }).format(new Date())} WIB`;
    };
    updateClock();
    setInterval(updateClock, 30000);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLanding);
} else {
    initLanding();
}

