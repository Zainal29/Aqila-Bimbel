<section class="hero pre" id="hero" data-scene="" aria-label="Bimbel Aqila Persada Semarang — Bimbingan Belajar Privat dan Reguler">
    {{-- Giant Display Word --}}
  <p class="bigname" aria-hidden="true" style="display:flex; flex-direction:column; align-items:center; line-height:0.9;">
    <span data-o="1" data-b="type" data-label="Display" style="display:block;">{!! $splitChars('Aqila') !!}</span>
    <span data-o="2" data-b="type" data-label="SubDisplay" style="display:block; font-size:0.42em; margin-top:0.18em; letter-spacing:-0.01em;">{!! $splitChars('Persada') !!}</span>
</p>
    {{-- Center Person Cut-Out Illustration from Storage --}}
    <div class="portrait" data-o="12" data-b="scan" data-label="Ilustrasi · Mentor Aqila">
        <img src="{{ asset('storage/Mr. Anto.svg') }}" alt="Mentor Bimbel Aqila Persada Semarang">
    </div>

    {{-- 3 Floating Comment Stickers --}}
    <span class="note n1" data-o="14" data-b="pop" data-label="Stiker" style="--c: var(--c2)">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 2.5l15 8.2-6.6 1.6-3.1 6.9z"/></svg>
        <b>Kak Dimas</b>Live GPS Mentor
    </span>
    <span class="note n2" data-o="15" data-b="pop" data-label="Stiker" style="--c: var(--c1)">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 2.5l15 8.2-6.6 1.6-3.1 6.9z"/></svg>
        <b>Kak Nisa</b>Modul LMS TK–SMP
    </span>
    <span class="note n3" data-o="16" data-b="pop" data-label="Stiker" style="--c: var(--c6)">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 2.5l15 8.2-6.6 1.6-3.1 6.9z"/></svg>
        <b>Kak Rara</b>Laporan Rutin
    </span>

    {{-- Top Navigation is provided by layouts/stitch-public --}}

    {{-- Bottom-Left Copy --}}
    <div class="copy">
        <p class="hello">
            <span data-o="2" data-b="type" data-label="Kicker">{!! $splitChars('Bimbel Aqila Persada Semarang') !!}</span>
            <i aria-hidden="true" data-o="11" data-b="pop" data-label="Emoji"></i>
        </p>
        <h1 class="line">
            <span class="hl">
                <span data-o="3" data-b="type" data-label="Judul">{!! $splitChars('Bimbel') !!}</span>
                <span class="blk" data-o="4" data-b="scan" data-label="Blok">privat</span>
                <span data-o="5" data-b="type" data-label="Judul">{!! $splitChars('&') !!}</span>
            </span>
            <span class="hl">
                <span data-o="6" data-b="type" data-label="Judul">{!! $splitChars('reguler') !!}</span>
                <span class="mark-w">
                    <span class="mark" data-o="47" data-b="line" data-label="Sorotan" aria-hidden="true"></span>
                    <span class="mark-t" data-o="7" data-b="type" data-label="Judul">{!! $splitChars('terpercaya.') !!}</span>
                </span>
            </span>
        </h1>
        <p class="intro" data-o="20" data-b="fade" data-label="Paragraf">
            Pendampingan belajar TK, SD, dan SMP di Semarang &amp; Online dengan mentor tersertifikasi, pantauan GPS kedatangan, dan rapor LMS rutin.
        </p>
        <div class="ctas" data-o="21" data-b="fade" data-label="Tombol CTA">
            <a class="btn" href="#paket">Pilih Paket <span aria-hidden="true">→</span></a>
            <a class="btn ghost" href="#tracking">Lihat Live GPS</a>
        </div>
    </div>

    {{-- Bottom-Right Availability & Stats --}}
    <div class="side">
        <p class="avail" data-o="22" data-b="fade" data-label="Status"><i></i>Pendaftaran Semester Baru Dibuka</p>
        <ul class="stats">
            <li data-o="23" data-b="count" data-label="Statistik Siswa">
                <b data-n="1500" data-suffix="+">1500+</b>
                <span>siswa aktif TK, SD &amp; SMP</span>
            </li>
            <li data-o="24" data-b="count" data-label="Statistik Mentor">
                <b data-n="85" data-suffix="+">85+</b>
                <span>mentor lulus seleksi CV</span>
            </li>
            <li data-o="25" data-b="count" data-label="Statistik Ulasan">
                <b data-n="1200" data-suffix="+">1200+</b>
                <span>ulasan orang tua (4.92★)</span>
            </li>
        </ul>
    </div>

    {{-- Multiplayer Cursors & Build Status --}}
    <div class="agents" id="hero-agents" aria-hidden="true"></div>
    <div class="status" id="hero-status" aria-live="polite">
        <i></i><span class="st-text">Menyiapkan ruang belajar…</span><span class="st-bar"><b></b></span>
    </div>

    <button type="button" class="replay" id="hero-replay">
        <span aria-hidden="true">↺</span> Ulangi animasi
    </button>
</section>

{{-- 3. MARQUEE STRIP --}}
<section class="clients" aria-label="Mata Pelajaran dan Layanan Utama">
    <p class="label">Fokus Mata Pelajaran &amp; Metode Belajar Bimbel Aqila Persada</p>
    <div class="marquee">
        <div class="mq-track">
            @php
                $subjects = [
                    ['Matematika', '--c1'], ['Bahasa Inggris', '--c2'], ['Calistung TK', '--c3'],
                    ['IPA Terpadu', '--c6'], ['Persiapan Ujian', '--c4'], ['Privat ke Rumah', '--c5'],
                    ['Kelas Online', '--c2'],
                ];
            @endphp
            @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                @foreach ($subjects as $sub)
                    <span><i style="background: var({{ $sub[1] }})"></i>{{ $sub[0] }}</span>
                @endforeach
            @endfor
        </div>
    </div>
</section>