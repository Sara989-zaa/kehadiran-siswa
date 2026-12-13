<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | SIPRESI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <script>
        // Terapkan status sidebar sebelum halaman digambar agar tidak berkedip
        try {
            if (localStorage.getItem('sidebarTutup') === '1') {
                document.documentElement.classList.add('sidebar-tutup');
            }
        } catch (e) {}
    </script>

    <style>
        :root { --lebar-sidebar: 250px; --lebar-mini: 84px; }

        body { font-family: 'Poppins', sans-serif; background: #f1f5f9; }

        /* ================= SIDEBAR ================= */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--lebar-sidebar);
            background: linear-gradient(180deg, #0f766e, #134e4a);
            color: #fff;
            display: flex; flex-direction: column;
            padding: 18px 8px 12px;
            z-index: 1040;
            transition: width .3s ease, transform .3s ease;
        }

        .brand {
            display: flex; align-items: center; gap: 10px;
            padding: 0 16px; margin-bottom: 18px; white-space: nowrap;
        }
        .brand-logo {
            position: relative; width: 42px; height: 42px; flex-shrink: 0;
            border-radius: 10px; overflow: hidden; background: #fff; color: #0f766e;
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
        }
        .brand-logo img {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: contain; background: #fff; padding: 4px;
        }
        .brand small { display: block; font-size: .7rem; opacity: .75; }

        .sidebar-menu {
            flex: 1; overflow-y: auto; overflow-x: hidden; padding: 0 8px;
            scrollbar-width: none;
        }
        .sidebar-menu::-webkit-scrollbar { width: 0; }

        .menu-label {
            font-size: .7rem; text-transform: uppercase; letter-spacing: .08em;
            opacity: .6; margin: 16px 14px 6px; white-space: nowrap;
        }

        /* Semua tombol di sidebar */
        .sidebar .menu {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,.82); text-decoration: none;
            padding: 10px 14px; border-radius: 12px; margin-bottom: 4px;
            font-size: .92rem; white-space: nowrap;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .sidebar .menu i { font-size: 1.15rem; flex-shrink: 0; }
        .sidebar .menu.active { background: rgba(255,255,255,.18); color: #fff; }
        .sidebar .menu:hover {
            background: rgba(255,255,255,.15); color: #fff;
            transform: scale(1.05);
            box-shadow: 0 8px 18px rgba(0,0,0,.25);
        }
        .sidebar .menu:active { transform: scale(.98); }

        /* ===== Bagian bawah: akun dan logout berdampingan ===== */
        .sidebar-bawah {
            display: flex; align-items: center; gap: 6px;
            padding: 10px 8px 0; margin-top: 8px;
            border-top: 1px solid rgba(255,255,255,.18);
        }
        .sidebar-bawah .menu { margin-bottom: 0; }
        .sidebar-bawah .menu-akun { flex: 1; min-width: 0; padding: 8px 10px; }
        .sidebar-bawah form { margin: 0; flex-shrink: 0; }

        .avatar {
            position: relative; width: 40px; height: 40px; flex-shrink: 0;
            border-radius: 50%; overflow: hidden; background: #14b8a6; color: #fff;
            font-weight: 600; border: 2px solid rgba(255,255,255,.6);
            display: flex; align-items: center; justify-content: center;
        }
        .avatar img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .akun-info { line-height: 1.2; min-width: 0; overflow: hidden; }
        .akun-info strong {
            display: block; font-size: .85rem;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .akun-info small { font-size: .7rem; opacity: .75; text-transform: capitalize; }

        /* Tombol logout berbentuk ikon */
        .sidebar .menu-keluar {
            background: none; border: 0; padding: 0;
            width: 44px; height: 44px; justify-content: center;
            font-family: inherit; cursor: pointer;
        }
        .sidebar .menu-keluar:hover { background: rgba(220,38,38,.55); }

        /* ================= KONTEN ================= */
        .main { min-height: 100vh; transition: margin-left .3s ease; }
        .topbar {
            position: sticky; top: 0; z-index: 1020;
            background: #fff; padding: 10px 24px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .btn-sidebar {
            width: 40px; height: 40px; border: 0; border-radius: 10px;
            background: #f1f5f9; color: #0f766e; font-size: 1.3rem;
            display: flex; align-items: center; justify-content: center;
            transition: transform .2s ease, background .2s ease;
        }
        .btn-sidebar:hover { background: #e2e8f0; transform: scale(1.1); }
        .content { padding: 24px; }

        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(15,23,42,.06); }
        .page-title { font-weight: 600; color: #0f172a; }
        .btn-primary { background: #0d9488; border-color: #0d9488; }
        .btn-primary:hover { background: #0f766e; border-color: #0f766e; }

        /* Kartu profil di jendela Tim Pembuat */
        .kartu-tim {
            padding: 20px 10px; border-radius: 14px; text-align: center;
            background: #f8fafc; border: 1px solid #e2e8f0;
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .kartu-tim:hover { transform: translateY(-6px); box-shadow: 0 14px 26px rgba(15,23,42,.16); }
        .foto-besar {
            position: relative; width: 96px; height: 96px; margin: 0 auto 12px;
            border-radius: 50%; overflow: hidden; background: #14b8a6; color: #fff;
            font-size: 2rem; font-weight: 600; border: 3px solid #0d9488;
            display: flex; align-items: center; justify-content: center;
        }
        .foto-besar img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }

        .sidebar-backdrop { display: none; }

        /* ===== LAYAR BESAR: sidebar mengecil menjadi ikon ===== */
        @media (min-width: 992px) {
            .main { margin-left: var(--lebar-sidebar); }

            html.sidebar-tutup .sidebar { width: var(--lebar-mini); }
            html.sidebar-tutup .main { margin-left: var(--lebar-mini); }
            html.sidebar-tutup .sidebar .teks,
            html.sidebar-tutup .sidebar .brand-teks { display: none; }
            html.sidebar-tutup .sidebar .brand { padding: 0; justify-content: center; }
            html.sidebar-tutup .sidebar .menu { justify-content: center; padding: 12px 0; }
            html.sidebar-tutup .sidebar .menu-label {
                font-size: 0; height: 1px; padding: 0; opacity: 1;
                background: rgba(255,255,255,.2); margin: 14px 12px;
            }

            /* Mode ikon: akun dan logout tersusun ke bawah agar muat */
            html.sidebar-tutup .sidebar-bawah { flex-direction: column; }
            html.sidebar-tutup .sidebar-bawah .menu-akun { flex: 0 0 auto; width: 100%; padding: 8px 0; }
        }

        /* ===== HP / TABLET: sidebar menggeser masuk ===== */
        @media (max-width: 991.98px) {
            .main { margin-left: 0; }
            .sidebar { transform: translateX(-100%); }
            html.sidebar-buka .sidebar { transform: translateX(0); box-shadow: 0 0 40px rgba(0,0,0,.45); }
            html.sidebar-buka .sidebar-backdrop {
                display: block; position: fixed; inset: 0;
                background: rgba(0,0,0,.45); z-index: 1035;
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="brand">
        <span class="brand-logo">
            <i class="bi bi-mortarboard-fill"></i>
            <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.remove()">
        </span>
        <div class="brand-teks">
            <strong>SIPRESI</strong>
            <small>Presensi Siswa</small>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a href="{{ url('/') }}" class="menu {{ request()->is('/') ? 'active' : '' }}" title="Dashboard">
            <i class="bi bi-speedometer2"></i><span class="teks">Dashboard</span>
        </a>

        <div class="menu-label">Master Data</div>
        <a href="{{ url('/kelas') }}" class="menu {{ request()->is('kelas*') ? 'active' : '' }}" title="Data Kelas">
            <i class="bi bi-building"></i><span class="teks">Data Kelas</span>
        </a>
        <a href="{{ url('/siswa') }}" class="menu {{ request()->is('siswa*') ? 'active' : '' }}" title="Data Siswa">
            <i class="bi bi-people"></i><span class="teks">Data Siswa</span>
        </a>

        <div class="menu-label">Kehadiran</div>
        <a href="{{ url('/kehadiran/input') }}" class="menu {{ request()->is('kehadiran/input') ? 'active' : '' }}" title="Input Kehadiran">
            <i class="bi bi-pencil-square"></i><span class="teks">Input Kehadiran</span>
        </a>
        <a href="{{ url('/kehadiran') }}" class="menu {{ request()->is('kehadiran') || request()->is('kehadiran/*/edit') ? 'active' : '' }}" title="Data Kehadiran">
            <i class="bi bi-calendar-check"></i><span class="teks">Data Kehadiran</span>
        </a>

        <div class="menu-label">Laporan</div>
        <a href="{{ url('/laporan') }}" class="menu {{ request()->is('laporan*') ? 'active' : '' }}" title="Laporan PDF">
            <i class="bi bi-file-earmark-pdf"></i><span class="teks">Laporan PDF</span>
        </a>

        <div class="menu-label">Dibuat Oleh</div>
        <a href="#" class="menu" data-bs-toggle="modal" data-bs-target="#modalTim" title="Tim Pembuat">
            <i class="bi bi-people-fill"></i><span class="teks">Tim Pembuat</span>
        </a>
    </nav>

    @auth
    <!-- Akun (kiri) dan logout (kanan) -->
    <div class="sidebar-bawah">
        <a href="{{ route('profil.edit') }}"
           class="menu menu-akun {{ request()->is('profil*') ? 'active' : '' }}" title="Profil saya">
            <span class="avatar">
                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                @if (Auth::user()->foto)
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}"
                         onerror="this.remove()">
                @endif
            </span>
            <span class="teks akun-info">
                <strong>{{ Auth::user()->name }}</strong>
                <small>{{ Auth::user()->role }}</small>
            </span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu menu-keluar" title="Logout" aria-label="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
    @endauth
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<!-- KONTEN -->
<div class="main">
    <div class="topbar">
        <button type="button" class="btn-sidebar" id="tombolSidebar"
                aria-label="Buka atau tutup menu">
            <i class="bi bi-list"></i>
        </button>
        <span class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>

    <div class="content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- JENDELA TIM PEMBUAT -->
<div class="modal fade" id="modalTim" tabindex="-1" aria-labelledby="judulTim" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: 0; border-radius: 18px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold" id="judulTim">Tim Pembuat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">SIPRESI dikembangkan oleh:</p>

                <div class="row g-3">
                    @foreach (config('tim.anggota') as $a)
                        <div class="col-6">
                            <div class="kartu-tim">
                                <span class="foto-besar">
                                    {{ strtoupper(mb_substr($a['nama'], 0, 1)) }}
                                    <img src="{{ asset('images/tim/' . $a['foto']) }}"
                                         alt="{{ $a['nama'] }}" onerror="this.remove()">
                                </span>
                                <div class="fw-semibold">{{ $a['nama'] }}</div>
                                <small class="text-muted d-block">{{ $a['nim'] }}</small>
                                @if (!empty($a['peran']))
                                    <span class="badge bg-success-subtle text-success-emphasis mt-2">
                                        {{ $a['peran'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Buka / tutup sidebar
    (function () {
        const html = document.documentElement;
        const layarKecil = function () {
            return window.matchMedia('(max-width: 991.98px)').matches;
        };

        document.getElementById('tombolSidebar').addEventListener('click', function () {
            if (layarKecil()) {
                html.classList.toggle('sidebar-buka');
            } else {
                const tutup = html.classList.toggle('sidebar-tutup');
                try { localStorage.setItem('sidebarTutup', tutup ? '1' : '0'); } catch (e) {}
            }
        });

        document.getElementById('sidebarBackdrop').addEventListener('click', function () {
            html.classList.remove('sidebar-buka');
        });
    })();
</script>
@stack('scripts')
</body>
</html>