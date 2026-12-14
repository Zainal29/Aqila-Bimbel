<x-layouts::stitch-public title="Masuk Portal — Bimbel Aqila Semarang">
    <section class="wrap" style="padding:40px 24px 20px;display:flex;justify-content:center;">
        <div class="card-white" style="width:min(460px, 100%);">
            <p class="eyebrow">Portal Terpadu /app &amp; /staf</p>
            <h1 style="margin:0 0 8px;font-family:var(--serif);font-size:30px;">Masuk ke Akun Anda</h1>
            <p style="margin:0 0 22px;font-size:13.5px;color:var(--dim);">
                Sistem akan otomatis mengarahkan ke Portal Siswa (<code>/app</code>), Panel Mentor (<code>/staf/mentor</code>), atau Panel Admin (<code>/staf/admin</code>).
            </p>

            @if ($errors->any())
                <div style="padding:10px 14px;border-radius:12px;background:rgba(251,92,56,0.12);color:#9a3412;font-size:13px;margin-bottom:16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" style="display:grid;gap:14px;">
                @csrf
                <div>
                    <label for="email" style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="field" required autofocus>
                </div>
                <div>
                    <label for="password" style="display:block;font-size:12px;font-weight:600;margin-bottom:6px;">Kata Sandi</label>
                    <input id="password" type="password" name="password" class="field" required>
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--dim);">
                    <input type="checkbox" name="remember"> Ingat sesi saya
                </label>
                <button type="submit" class="btn-dark" style="width:100%;padding:12px;">Masuk Portal &rarr;</button>
            </form>

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line);display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;font-size:12.5px;color:var(--dim);">
                <a href="{{ route('katalog') }}" style="text-decoration:underline;">Daftar Siswa</a>
                <a href="{{ route('mentor.register') }}" style="text-decoration:underline;">Daftar Mitra Mentor</a>
            </div>
        </div>
    </section>
</x-layouts::stitch-public>
