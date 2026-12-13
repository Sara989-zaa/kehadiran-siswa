@php
    // Ambil semua foto di public/images/login secara otomatis (sama dengan halaman login)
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
    <title>Daftar | SIPRESI</title>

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

        .lapisan {
            position: absolute; inset: 0; z-index: 4;
            background: linear-gradient(160deg, rgba(6, 60, 56, .62), rgba(15, 23, 42, .50));
        }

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

        /* ===== KARTU REGISTER ===== */
        .register-card, .footer-kecil { position: relative; z-index: 5; }

        .register-card {
            width: 100%; max-width: 480px;
            background: rgba(255, 255, 255, .93);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 22px;
            padding: 34px 34px 28px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, .40);
            animation: muncul .7s ease both;
        }
        @keyframes muncul {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: none; }
        }

        .logo-wrap {
            position: relative; width: 64px; height: 64px; margin: 0 auto 12px;
            border-radius: 50%; overflow: hidden;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            color: #fff; font-size: 1.7rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 20px rgba(13, 148, 136, .45);
            border: 3px solid #fff;
        }
        .logo-wrap img {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: contain; background: #fff; padding: 7px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700; font-size: 1.7rem;
            letter-spacing: .14em; color: #0f3d3a;
            text-align: center; margin: 0;
        }
        .garis {
            width: 46px; height: 3px; border-radius: 3px;
            background: #f5c542; margin: 8px auto 10px;
        }
        .sub-brand { text-align: center; color: #64748b; font-size: .85rem; margin-bottom: 20px; }

        .form-label { font-size: .85rem; font-weight: 500; color: #334155; margin-bottom: .25rem; }
        .input-group-text { background: #f1f5f9; border-color: #dbe3ea; color: #0f766e; }
        .form-control { height: 44px; border-color: #dbe3ea; }
        .form-control:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 .2rem rgba(13, 148, 136, .18);
        }
        .btn-mata { border-color: #dbe3ea; background: #f1f5f9; color: #64748b; }
        .btn-mata:hover { background: #e2e8f0; color: #0f766e; }
        .petunjuk { font-size: .75rem; color: #94a3b8; }

        .btn-daftar {
            height: 48px; border: 0; border-radius: 12px; color: #fff;
            font-weight: 600; letter-spacing: .03em;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            box-shadow: 0 10px 22px rgba(13, 148, 136, .40);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .btn-daftar:hover {
            color: #fff; transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(13, 148, 136, .50);
        }

        .masuk { text-align: center; font-size: .9rem; color: #64748b; margin: 20px 0 0; }
        .masuk a { color: #0f766e; font-weight: 600; text-decoration: none; }
        .masuk a:hover { text-decoration: underline; }

        .footer-kecil { margin-top: 20px; color: rgba(255, 255, 255, .8); font-size: .78rem; text-align: center; }

        @media (max-width: 480px) { .register-card { padding: 28px 20px 24px; } }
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

    <div class="register-card">

        <div class="logo-wrap">
            <i class="bi bi-mortarboard-fill"></i>
            <img src="{{ asset('images/logo.png') }}" alt="Logo SIPRESI" onerror="this.remove()">
        </div>

        <h1 class="brand">SIPRESI</h1>
        <div class="garis"></div>
        <p class="sub-brand">Buat akun baru untuk mulai menggunakan aplikasi</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" name="name" class="form-control"
                           placeholder="Nama lengkap"
                           value="{{ old('name') }}" required autofocus>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Username"
                               value="{{ old('username') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               placeholder="Email"
                               value="{{ old('email') }}" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    <button type="button" class="btn btn-mata" data-target="password"
                            aria-label="Tampilkan atau sembunyikan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control" placeholder="Ulangi password"
                           autocomplete="new-password" required>
                    <button type="button" class="btn btn-mata" data-target="password_confirmation"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-daftar w-100">
                <i class="bi bi-person-plus"></i> Daftar
            </button>
        </form>

        <p class="masuk">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>

    <div class="footer-kecil">&copy; {{ date('Y') }} SIPRESI &middot; Sistem Informasi Kehadiran Siswa</div>

    <script>
        // Tombol lihat / sembunyikan password (untuk kedua kolom password)
        document.querySelectorAll('.btn-mata').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const input  = document.getElementById(tombol.dataset.target);
                const ikon   = tombol.querySelector('i');
                const tampil = input.type === 'password';

                input.type     = tampil ? 'text' : 'password';
                ikon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });

        // Latar belakang berganti dengan perpaduan halus dan sapuan gradasi
        (function () {
            const daftar = @json($urlGambar);
            if (!daftar.length) return;

            const lapis  = [document.getElementById('lapisA'), document.getElementById('lapisB')];
            const sapuan = document.getElementById('sapuan');

            const JEDA   = 3500;   // lama tiap gambar tampil (ms)
            const DURASI = 1200;   // lama perpaduan antar gambar (ms), samakan dengan CSS

            let depan = 0;
            let nomor = 0;
            let sibuk = false;

            function muat(url, selesai) {
                const img = new Image();
                img.onload  = function () { selesai(true); };
                img.onerror = function () { selesai(false); };
                img.src = url;
            }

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

                muat(daftar[nBaru], function (ok) {
                    if (!ok) { nomor = nBaru; sibuk = false; return; }

                    const belakang = 1 - depan;
                    const baru = lapis[belakang];
                    const lama = lapis[depan];

                    baru.style.backgroundImage = 'url("' + daftar[nBaru] + '")';
                    baru.style.zIndex = 2;
                    lama.style.zIndex = 1;

                    sapuan.classList.remove('jalan');
                    void sapuan.offsetWidth;
                    sapuan.classList.add('jalan');

                    baru.classList.add('tampil');

                    setTimeout(function () {
                        lama.classList.remove('tampil');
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