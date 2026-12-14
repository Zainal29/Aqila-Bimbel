<script>
    (function () {
        // 1. Theme Persistence (Dark / Light Mode)
        const root = document.documentElement;
        const themeBtn = document.getElementById('aqila-theme-toggle');
        const themeIcon = document.getElementById('aqila-theme-icon');
        const themeLabel = document.getElementById('aqila-theme-label');

        function applyTheme(theme) {
            if (theme === 'light') {
                root.setAttribute('data-theme', 'light');
                if (themeIcon) themeIcon.textContent = '☾';
                if (themeLabel) themeLabel.textContent = 'Mode Gelap';
            } else {
                root.removeAttribute('data-theme');
                if (themeIcon) themeIcon.textContent = '☀';
                if (themeLabel) themeLabel.textContent = 'Mode Terang';
            }
            localStorage.setItem('aqila_theme', theme);
        }

        const savedTheme = localStorage.getItem('aqila_theme') || 'dark';
        applyTheme(savedTheme);

        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                const nextTheme = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
                applyTheme(nextTheme);
            });
        }

        // 2. 3D Orbiting Cards on Hero Stage
        const band = document.getElementById('aqila-band');
        if (!band) return;

        const cardsData = [
            { tag: 'GPS TELEMETRY', title: 'Check-In Mentor Terverifikasi di Lokasi' },
            { tag: 'PRIVAT SEMARANG', title: 'Guru Datang ke Rumah Sesuai Jadwal' },
            { tag: 'MODUL TK–SMP', title: 'Calistung, Matematika, IPA & Bahasa Inggris' },
            { tag: 'RAPOR DIGITAL', title: 'Evaluasi Pemahaman Siswa Setiap Pertemuan' },
            { tag: 'MENTOR TERSELEKSI', title: 'Mahasiswa & Lulusan PTN Semarang Teruji' },
            { tag: 'KELAS REGULER', title: 'Kelompok Kecil Fokus & Interaktif' }
        ];

        const cardEls = cardsData.map(function (item) {
            const el = document.createElement('div');
            el.className = 'orbit-card';
            el.innerHTML =
                '<div class="card-meta">' +
                    '<span class="card-tag">' + item.tag + '</span>' +
                    '<div class="card-title">' + item.title + '</div>' +
                '</div>';
            band.appendChild(el);
            return el;
        });

        let angleOffset = 0;
        const total = cardEls.length;
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function renderOrbit() {
            const radiusX = Math.min(window.innerWidth * 0.34, 460);
            const radiusZ = Math.min(window.innerWidth * 0.22, 280);

            for (let i = 0; i < total; i++) {
                const theta = ((i / total) * Math.PI * 2) + angleOffset;
                const x = Math.sin(theta) * radiusX;
                const z = Math.cos(theta) * radiusZ;
                const depthRatio = (z + radiusZ) / (2 * radiusZ); // 0 (belakang) .. 1 (depan)
                const scale = 0.72 + (depthRatio * 0.32);
                const opacity = 0.25 + (depthRatio * 0.75);

                cardEls[i].style.transform =
                    'translate3d(' + x.toFixed(1) + 'px, -50%, ' + z.toFixed(1) + 'px) ' +
                    'translateX(-50%) scale(' + scale.toFixed(3) + ')';
                cardEls[i].style.opacity = opacity.toFixed(2);
                cardEls[i].style.zIndex = Math.round(depthRatio * 10);
            }

            if (!prefersReduced) {
                angleOffset += 0.0022;
                requestAnimationFrame(renderOrbit);
            }
        }

        renderOrbit();
    })();
</script>