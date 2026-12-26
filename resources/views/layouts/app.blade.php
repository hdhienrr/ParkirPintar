<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul') · ParkirPintar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/parkirpintar.css') }}?v=51">
    <script>
        // Transisi halaman hanya antara beranda/peraturan dan masuk/daftar. Halaman lain berpindah seperti biasa.
        // Dijalankan sebelum halaman pertama kali digambar.
        addEventListener('pagereveal', (e) => {
            if (!e.viewTransition) return;
            const halamanAkun = @json([route('login'), route('register')]);
            const halamanTransisi = [...halamanAkun, ...@json([route('beranda'), route('peraturan')])];
            const tanpaQuery = (url) => url.split(/[?#]/)[0].replace(/\/$/, '');
            const ikut = (url) => halamanTransisi.some((h) => tanpaQuery(h) === tanpaQuery(url));
            const asal = window.navigation?.activation?.from?.url;
            if (!asal || !ikut(asal) || !ikut(location.href)) {
                e.viewTransition.skipTransition();
                return;
            }
            // Jenis transisi menentukan urutan gerak di CSS: masuk ke halaman akun, keluar dari halaman akun,
            // atau berpindah antara masuk dan daftar.
            const halamanIniAkun = (url) => halamanAkun.some((h) => tanpaQuery(h) === tanpaQuery(url));
            const keAkun = halamanIniAkun(location.href);
            const dariAkun = halamanIniAkun(asal);
            e.viewTransition.types?.add(keAkun && dariAkun ? 'antar-akun' : (keAkun ? 'ke-akun' : 'dari-akun'));
            document.documentElement.classList.add('lewat-transisi');
        });
    </script>
    @stack('kepala')
</head>
<body class="@yield('kelas-body')">
<header class="topbar">
    <a href="{{ route('beranda') }}" class="brand" aria-label="ParkirPintar, beranda">
        <span class="brand-logo" aria-hidden="true">P</span>
        <span>ParkirPintar</span>
    </a>
    <button type="button" class="tombol-menu" id="tombol-menu" aria-expanded="false" aria-controls="menu-utama" aria-label="Buka menu">
        <span class="garis-menu" aria-hidden="true"></span>
    </button>
    <div class="menu-utama" id="menu-utama">
        <nav class="nav" aria-label="Menu utama">
            @php($rute = request()->route()?->getName() ?? '')
            @php($jenisAktif = request()->route('jenis'))
            <a href="{{ route('beranda') }}" @class(['aktif' => $rute === 'beranda'])>Beranda</a>
            @can('booking')
                <a href="{{ route('booking.create') }}" @class(['aktif' => $rute === 'booking.create'])>Booking</a>
                <a href="{{ route('booking.index') }}" @class(['aktif' => in_array($rute, ['booking.index', 'booking.show'], true)])>Booking saya</a>
            @endcan
            @can('admin')
                <a href="{{ route('parkir', 'mobil') }}" @class(['aktif' => $rute === 'parkir' && $jenisAktif === 'mobil'])>Parkir Mobil</a>
                <a href="{{ route('parkir', 'motor') }}" @class(['aktif' => $rute === 'parkir' && $jenisAktif === 'motor'])>Parkir Motor</a>
                <a href="{{ route('admin.booking.index') }}" @class(['aktif' => str_starts_with($rute, 'admin.booking.')])>Booking</a>
                <a href="{{ route('areas.index') }}" @class(['aktif' => str_starts_with($rute, 'areas.')])>Area</a>
                <a href="{{ route('reports.occupancy') }}" @class(['aktif' => str_starts_with($rute, 'reports.')])>Laporan</a>
            @endcan
            <a href="{{ route('peraturan') }}" @class(['aktif' => $rute === 'peraturan'])>Peraturan</a>
        </nav>
        <div class="topbar-kanan">
            <span class="jam" id="jam" aria-label="Waktu sekarang">{{ now()->format('d M Y, H:i') }}</span>
            @auth
                <span class="nama-akun">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="tombol tombol-kecil">Keluar</button>
                </form>
            @else
                <a href="{{ route('register') }}" @class(['tombol', 'tombol-kecil', 'tombol-utama' => $rute === 'login'])>Daftar</a>
                <a href="{{ route('login') }}" @class(['tombol', 'tombol-kecil', 'tombol-utama' => $rute !== 'login'])>Masuk</a>
            @endauth
        </div>
    </div>
</header>

@hasSection('penuh')
    @yield('penuh')
@else
    <main class="konten">
        <div class="judul-halaman">
            <div>
                <p class="label">@yield('label')</p>
                <h1>@yield('judul')</h1>
            </div>
            @yield('aksi-judul')
        </div>

        @yield('isi')
    </main>
@endif

<script>
    (function () {
        const jam = document.getElementById('jam');
        const format = new Intl.DateTimeFormat('id-ID', {
            day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta',
        });
        const tulis = () => { jam.textContent = format.format(new Date()).replace(/\./g, ':'); };
        tulis();
        setInterval(tulis, 30000);

        // Navbar memendek dan berbayang setelah halaman digulir.
        const topbar = document.querySelector('.topbar');
        const cekGulir = () => topbar.classList.toggle('tergulir', window.scrollY > 10);
        window.addEventListener('scroll', cekGulir, { passive: true });
        cekGulir();

        // Layar kecil: menu dibuka dengan tombol. Status buka hanya disimpan di aria-expanded, CSS mengikutinya.
        const tombolMenu = document.getElementById('tombol-menu');
        const menuTerbuka = () => tombolMenu.getAttribute('aria-expanded') === 'true';
        const aturMenu = (buka) => {
            tombolMenu.setAttribute('aria-expanded', String(buka));
            tombolMenu.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
        };
        tombolMenu.addEventListener('click', () => aturMenu(!menuTerbuka()));
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape' || !menuTerbuka()) return;
            aturMenu(false);
            tombolMenu.focus();
        });
        document.addEventListener('click', (e) => {
            if (menuTerbuka() && !topbar.contains(e.target)) aturMenu(false);
        });
        window.matchMedia('(min-width: 1101px)').addEventListener('change', () => aturMenu(false));
        // Kembali lewat tombol back: halaman tidak muncul dengan menu masih terbuka.
        window.addEventListener('pagehide', () => aturMenu(false));
    })();
</script>
@stack('skrip')
</body>
</html>
