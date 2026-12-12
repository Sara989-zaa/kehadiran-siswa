@php
    // Ambil semua foto di public/images/login secara otomatis
    $folder = public_path('images/login');
    $berkas = is_dir($folder)
        ? collect(scandir($folder))
            ->filter(fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
        : collect();
    $urlGambar = $berkas->map(fn ($f) => asset('images/login/' . rawurlencode($f)))->all();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIPRESI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 24px;
        }

        /* ===== LATAR BELAKANG BERGANTI ===== */
        .latar {
            position: fixed; inset: 0; z-index: 0; overflow: hidden;
            background: linear-gradient(160deg, #0f766e, #134e4a);
        }
        .lapis {
            position: absolute; inset: 0;
            background-size: cover; background-position: center;
            opacity: 0; transition: opacity 1.2s ease-in-out;
        }
        .lapis.tampil { opacity: 1; }

        /* Lapisan hijau gelap agar kartu tetap terbaca */
        .lapisan {
            position: absolute; inset: 0; z-index: 4;
            background: linear-gradient(160deg, rgba(6, 60, 56, .62), rgba(15, 23, 42, .50));
        }

        /* Gradasi yang menyapu layar saat gambar berganti */
        .sapuan {
            position: absolute; inset: 0; z-index: 5; pointer-events: none;
            opacity: 0; transform: translateX(-100%);
            background: linear-gradient(100deg,
                transparent 0%, transparent 30%,
                rgba(20, 184, 166, .50) 45%,
                rgba(245, 197, 66, .42) 55%,
                transparent 70%, transparent 100%);
        }
        .sapuan.jalan { animation: sapu 1.6s ease-in-out; }
        @keyframes sapu {
            0%   { transform: translateX(-100%); opacity: 0; }
            20%  { opacity: 1; }
            80%  { opacity: 1; }
            100% { transform: translateX(100%); opacity: 0; }
        }

        /* ===== KARTU LOGIN ===== */
        .login-card, .footer-kecil { position: relative; z-index: 5; }

        .login-card {
            width: 100%; max-width: 420px;
            background: rgba(255, 255, 255, .93);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 22px;
            padding: 40px 36px 32px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, .40);
            animation: muncul .7s ease both;
        }
        @keyframes muncul {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: none; }
        }

        .logo-wrap {
            position: relative; width: 76px; height: 76px; margin: 0 auto 16px;
            border-radius: 50%; overflow: hidden;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            color: #fff; font-size: 2rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 20px rgba(13, 148, 136, .45);
            border: 3px solid #fff;
        }
        .logo-wrap img {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: contain; background: #fff; padding: 8px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700; font-size: 1.9rem;
            letter-spacing: .14em; color: #0f3d3a;
            text-align: center; margin: 0;
        }
        .garis {
            width: 46px; height: 3px; border-radius: 3px;
            background: #f5c542; margin: 10px auto 12px;
        }
        .sub-brand { text-align: center; color: #64748b; font-size: .85rem; margin-bottom: 26px; }

        .form-label { font-size: .85rem; font-weight: 500; color: #334155; }
        .input-group-text { background: #f1f5f9; border-color: #dbe3ea; color: #0f766e; }
        .form-control { height: 46px; border-color: #dbe3ea; }
        .form-control:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 .2rem rgba(13, 148, 136, .18);
        }
        .btn-mata { border-color: #dbe3ea; background: #f1f5f9; color: #64748b; }
        .btn-mata:hover { background: #e2e8f0; color: #0f766e; }

        .btn-login {
            height: 48px; border: 0; border-radius: 12px; color: #fff;
            font-weight: 600; letter-spacing: .03em;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            box-shadow: 0 10px 22px rgba(13, 148, 136, .40);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .btn-login:hover {
            color: #fff; transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(13, 148, 136, .50);
        }

        .daftar { text-align: center; font-size: .9rem; color: #64748b; margin: 22px 0 0; }
        .daftar a { color: #0f766e; font-weight: 600; text-decoration: none; }
        .daftar a:hover { text-decoration: underline; }

        .footer-kecil { margin-top: 22px; color: rgba(255, 255, 255, .8); font-size: .78rem; text-align: center; }

        @media (max-width: 480px) { .login-card { padding: 32px 22px 26px; } }
        @media (prefers-reduced-motion: reduce) {
            .sapuan { display: none; }
            .lapis { transition-duration: .01s; }
        }
    </style>
</head>
<body>

    <!-- Latar belakang berganti -->
    <div class="latar" aria-hidden="true">
        <div class="lapis" id="lapisA"></div>
        <div class="lapis" id="lapisB"></div>
        <div class="lapisan"></div>
        <div class="sapuan" id="sapuan"></div>
    </div>

    <div class="login-card">

        <div class="logo-wrap">
            <i class="bi bi-mortarboard-fill"></i>
            <img src="{{ asset('images/logo.png') }}" alt="Logo SIPRESI" onerror="this.remove()">
        </div>

        <h1 class="brand">SIPRESI</h1>
        <div class="garis"></div>
        <p class="sub-brand">Sistem Informasi Kehadiran Siswa</p>

        @if (session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control"
                           placeholder="Masukkan username"
                           value="{{ old('username') }}" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Masukkan password" required>
                    <button type="button" class="btn btn-mata" id="tombolMata"
                            aria-label="Tampilkan atau sembunyikan password">
                        <i class="bi bi-eye" id="ikonMata"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <p class="daftar">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </div>

    <div class="footer-kecil">&copy; {{ date('Y') }} SIPRESI &middot; Sistem Informasi Kehadiran Siswa</div>

    <script>
        // Tombol lihat / sembunyikan password
        document.getElementById('tombolMata').addEventListener('click', function () {
            const input  = document.getElementById('password');
            const ikon   = document.getElementById('ikonMata');
            const tampil = input.type === 'password';

            input.type     = tampil ? 'text' : 'password';
            ikon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        // Latar belakang berganti dengan perpaduan halus dan sapuan gradasi
        (function () {
            const daftar = @json($urlGambar);
            if (!daftar.length) return;

            const lapis  = [document.getElementById('lapisA'), document.getElementById('lapisB')];
            const sapuan = document.getElementById('sapuan');

            const JEDA   = 3500;   // lama tiap gambar tampil (ms)
            const DURASI = 1200;   // lama perpaduan antar gambar (ms), samakan dengan CSS

            let depan  = 0;        // lapis yang sedang tampil
            let nomor  = 0;        // gambar yang sedang tampil
            let sibuk  = false;

            function muat(url, selesai) {
                const img = new Image();
                img.onload  = function () { selesai(true); };
                img.onerror = function () { selesai(false); };
                img.src = url;
            }

            // Gambar pertama
            muat(daftar[0], function (ok) {
                if (!ok) return;
                lapis[0].style.backgroundImage = 'url("' + daftar[0] + '")';
                lapis[0].classList.add('tampil');
            });

            if (daftar.length < 2) return;

            function berikutnya() {
                if (sibuk) return;
                sibuk = true;

                const nBaru = (nomor + 1) % daftar.length;

                // Gambar berikutnya dimuat dulu agar tidak berkedip
                muat(daftar[nBaru], function (ok) {
                    if (!ok) { nomor = nBaru; sibuk = false; return; }

                    const belakang = 1 - depan;
                    const baru = lapis[belakang];
                    const lama = lapis[depan];

                    baru.style.backgroundImage = 'url("' + daftar[nBaru] + '")';
                    baru.style.zIndex = 2;
                    lama.style.zIndex = 1;

                    // Gradasi menyapu layar
                    sapuan.classList.remove('jalan');
                    void sapuan.offsetWidth;
                    sapuan.classList.add('jalan');

                    // Gambar baru muncul perlahan di atas gambar lama
                    baru.classList.add('tampil');

                    setTimeout(function () {
                        lama.classList.remove('tampil');   // sudah tertutup penuh
                        depan = belakang;
                        nomor = nBaru;
                        sibuk = false;
                    }, DURASI + 100);
                });
            }

            setInterval(berikutnya, JEDA);
        })();
    </script>
</body>
</html>