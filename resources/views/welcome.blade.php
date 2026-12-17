<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} | Beranda</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8F7F4] text-[#161614] antialiased">
        <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

        <header class="border-b border-[#E5E3DC] bg-white/90">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-5 py-3.5 sm:px-8">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-2.5 text-base font-semibold tracking-tight text-[#161614]">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-[#0F5C4D] text-white">
                        <x-app-logo-icon class="size-4 fill-current" aria-hidden="true" />
                    </span>
                    <span>{{ config('app.name', 'Laravel') }}</span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-2 md:flex">
                    <a href="#fitur" class="inline-flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium text-[#575651] transition-colors hover:bg-[#EFECE4] hover:text-[#161614]">
                        Ringkasan
                    </a>
                    <a href="#alur" class="inline-flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium text-[#575651] transition-colors hover:bg-[#EFECE4] hover:text-[#161614]">
                        Struktur Form
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="ms-2 inline-flex min-h-11 items-center rounded-lg bg-[#0F5C4D] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#0B463B]">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="ms-2 inline-flex min-h-11 items-center rounded-lg border border-[#78756E] bg-white px-4 text-sm font-medium text-[#161614] transition-colors hover:bg-[#F3F1EB]">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-lg bg-[#0F5C4D] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#0B463B]">
                            Buat Akun
                        </a>
                    @endauth
                </nav>

                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav"
                    class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-[#78756E] bg-white px-3.5 text-sm font-medium text-[#161614] hover:bg-[#F3F1EB] md:hidden"
                >
                    <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>

            <nav id="mobile-nav" data-mobile-menu aria-label="Navigasi seluler" hidden class="border-t border-[#E5E3DC] bg-white px-5 py-4 md:hidden">
                <div class="flex flex-col gap-2">
                    <a href="#fitur" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium text-[#161614] hover:bg-[#F3F1EB]">
                        Ringkasan
                    </a>
                    <a href="#alur" class="inline-flex min-h-11 items-center rounded-lg px-3 text-sm font-medium text-[#161614] hover:bg-[#F3F1EB]">
                        Struktur Form
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mt-2 inline-flex min-h-11 items-center justify-center rounded-lg bg-[#0F5C4D] px-4 text-sm font-semibold text-white hover:bg-[#0B463B]">
                            Buka Dashboard
                        </a>
                    @else
                        <div class="mt-2 grid grid-cols-2 gap-3">
                            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#78756E] bg-white px-4 text-sm font-medium text-[#161614] hover:bg-[#F3F1EB]">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#0F5C4D] px-4 text-sm font-semibold text-white hover:bg-[#0B463B]">
                                Buat Akun
                            </a>
                        </div>
                    @endauth
                </div>
            </nav>
        </header>

        <main id="main-content" tabindex="-1">
            <section class="mx-auto grid w-full max-w-6xl gap-10 px-5 py-12 sm:px-8 md:py-20 lg:grid-cols-12 lg:items-center lg:gap-12">
                <div class="min-w-0 lg:col-span-7">
                    <h1 class="text-[clamp(2rem,4.4vw,3.35rem)] leading-[1.12] font-semibold tracking-tight text-[#161614]">
                        Masuk dan kelola sesi Anda dalam satu aplikasi Laravel yang ringkas.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-[#575651] sm:text-lg">
                        Dibangun di atas Laravel {{ app()->version() }} dengan alur autentikasi langsung: daftar memakai email dan password, masuk ke akun Anda, lalu akses dashboard bawaan tanpa langkah tambahan.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#0F5C4D] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#0B463B]">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#0F5C4D] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#0B463B]">
                                Buat Akun
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#78756E] bg-white px-6 text-sm font-semibold text-[#161614] transition-colors hover:bg-[#F3F1EB]">
                                Masuk ke Akun
                            </a>
                        @endauth
                    </div>
                </div>

                <aside aria-label="Peta halaman aplikasi" class="min-w-0 lg:col-span-5">
                    <div class="rounded-xl border border-[#E5E3DC] bg-white p-6 shadow-xs sm:p-7">
                        <div class="flex items-center justify-between border-b border-[#E5E3DC] pb-4">
                            <h2 class="text-sm font-semibold text-[#161614]">Halaman yang Tersedia</h2>
                            <span class="text-xs font-medium text-[#575651]">Laravel {{ app()->version() }}</span>
                        </div>

                        <ul class="mt-3 divide-y divide-[#E5E3DC]">
                            <li class="py-3.5">
                                <a href="{{ route('home') }}" class="group flex min-h-11 items-center justify-between gap-3 rounded-lg px-2 transition-colors hover:bg-[#F8F7F4]">
                                    <div>
                                        <p class="text-sm font-semibold text-[#161614]">Landing Page</p>
                                        <p class="text-xs text-[#575651]">Rute / untuk pengenalan dan navigasi utama</p>
                                    </div>
                                    <span class="text-xs font-semibold text-[#0F5C4D]">Aktif</span>
                                </a>
                            </li>
                            <li class="py-3.5">
                                <a href="{{ route('login') }}" class="group flex min-h-11 items-center justify-between gap-3 rounded-lg px-2 transition-colors hover:bg-[#F8F7F4]">
                                    <div>
                                        <p class="text-sm font-semibold text-[#161614]">Halaman Masuk</p>
                                        <p class="text-xs text-[#575651]">Rute /login dengan email dan password</p>
                                    </div>
                                    <span class="text-xs font-semibold text-[#0F5C4D] underline underline-offset-4">Buka</span>
                                </a>
                            </li>
                            <li class="py-3.5">
                                <a href="{{ route('register') }}" class="group flex min-h-11 items-center justify-between gap-3 rounded-lg px-2 transition-colors hover:bg-[#F8F7F4]">
                                    <div>
                                        <p class="text-sm font-semibold text-[#161614]">Halaman Daftar</p>
                                        <p class="text-xs text-[#575651]">Rute /register dengan email, password, ulangi password</p>
                                    </div>
                                    <span class="text-xs font-semibold text-[#0F5C4D] underline underline-offset-4">Buka</span>
                                </a>
                            </li>
                            <li class="pt-3.5">
                                <a href="{{ route('dashboard') }}" class="group flex min-h-11 items-center justify-between gap-3 rounded-lg px-2 transition-colors hover:bg-[#F8F7F4]">
                                    <div>
                                        <p class="text-sm font-semibold text-[#161614]">Dashboard Bawaan</p>
                                        <p class="text-xs text-[#575651]">Rute /dashboard terproteksi autentikasi</p>
                                    </div>
                                    <span class="text-xs font-semibold text-[#0F5C4D] underline underline-offset-4">
                                        @auth Buka @else Masuk dulu @endauth
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </aside>
            </section>

            <section id="fitur" class="border-t border-[#E5E3DC] bg-white">
                <div class="mx-auto grid w-full max-w-6xl gap-10 px-5 py-14 sm:px-8 md:py-20 lg:grid-cols-12 lg:gap-12">
                    <div class="min-w-0 lg:col-span-5">
                        <h2 class="text-[clamp(1.5rem,2.6vw,2.1rem)] leading-tight font-semibold tracking-tight text-[#161614]">
                            Hanya kolom yang dibutuhkan pengguna.
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-[#575651] sm:text-base">
                            Setiap halaman memangkas input yang tidak diperlukan supaya proses daftar dan masuk tetap cepat di perangkat seluler maupun desktop.
                        </p>
                    </div>

                    <ol class="min-w-0 divide-y divide-[#E5E3DC] border-t border-b border-[#E5E3DC] lg:col-span-7">
                        <li class="grid gap-3 py-6 sm:grid-cols-12 sm:gap-6">
                            <span class="text-xs font-semibold tracking-wider text-[#0F5C4D] sm:col-span-2">01</span>
                            <div class="sm:col-span-10">
                                <h3 class="text-base font-semibold text-[#161614]">Login dua kolom</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#575651]">
                                    Form masuk hanya meminta email dan password dengan dukungan pengelola sandi peramban dan tombol tampilkan password.
                                </p>
                            </div>
                        </li>
                        <li class="grid gap-3 py-6 sm:grid-cols-12 sm:gap-6">
                            <span class="text-xs font-semibold tracking-wider text-[#0F5C4D] sm:col-span-2">02</span>
                            <div class="sm:col-span-10">
                                <h3 class="text-base font-semibold text-[#161614]">Registrasi dengan konfirmasi</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#575651]">
                                    Pendaftaran memeriksa format email, panjang minimal 8 karakter, dan kecocokan kolom ulangi password sebelum membuat akun.
                                </p>
                            </div>
                        </li>
                        <li class="grid gap-3 py-6 sm:grid-cols-12 sm:gap-6">
                            <span class="text-xs font-semibold tracking-wider text-[#0F5C4D] sm:col-span-2">03</span>
                            <div class="sm:col-span-10">
                                <h3 class="text-base font-semibold text-[#161614]">Dashboard bawaan Livewire</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#575651]">
                                    Setelah login atau mendaftar, sesi langsung diarahkan ke halaman dashboard bawaan lengkap dengan navigasi profil, pengaturan tampilan, dan keluar akun.
                                </p>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>

            <section id="alur" class="border-t border-[#E5E3DC] bg-[#F8F7F4]">
                <div class="mx-auto grid w-full max-w-6xl gap-10 px-5 py-14 sm:px-8 md:py-20 lg:grid-cols-12 lg:items-start lg:gap-12">
                    <div class="min-w-0 lg:col-span-6">
                        <div class="rounded-xl border border-[#E5E3DC] bg-white p-6">
                            <h2 class="mb-4 text-base font-semibold text-[#161614]">Pratinjau Struktur Form</h2>
                            <div role="tablist" aria-label="Pratinjau struktur form" class="flex gap-2 border-b border-[#E5E3DC] pb-3">
                                <button
                                    type="button"
                                    role="tab"
                                    id="tab-login"
                                    data-auth-tab
                                    aria-selected="true"
                                    aria-controls="panel-login"
                                    tabindex="0"
                                    class="min-h-11 rounded-lg px-4 text-sm font-semibold text-[#161614] aria-selected:bg-[#0F5C4D] aria-selected:text-white"
                                >
                                    Form Masuk
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    id="tab-register"
                                    data-auth-tab
                                    aria-selected="false"
                                    aria-controls="panel-register"
                                    tabindex="-1"
                                    class="min-h-11 rounded-lg px-4 text-sm font-semibold text-[#575651] aria-selected:bg-[#0F5C4D] aria-selected:text-white"
                                >
                                    Form Daftar
                                </button>
                            </div>

                            <div role="tabpanel" id="panel-login" aria-labelledby="tab-login" class="pt-5">
                                <h3 class="text-sm font-semibold text-[#161614]">Kolom pada halaman /login</h3>
                                <ul class="mt-3 space-y-2 text-sm text-[#575651]">
                                    <li class="flex items-center justify-between border-b border-[#F0EEE8] py-2">
                                        <span>Email</span>
                                        <span class="font-medium text-[#161614]">type="email"</span>
                                    </li>
                                    <li class="flex items-center justify-between py-2">
                                        <span>Password</span>
                                        <span class="font-medium text-[#161614]">type="password"</span>
                                    </li>
                                </ul>
                                <div class="mt-5">
                                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[#78756E] bg-white px-4 text-sm font-semibold text-[#161614] hover:bg-[#F3F1EB]">
                                        Buka Halaman Masuk
                                    </a>
                                </div>
                            </div>

                            <div role="tabpanel" id="panel-register" aria-labelledby="tab-register" hidden class="pt-5">
                                <h3 class="text-sm font-semibold text-[#161614]">Kolom pada halaman /register</h3>
                                <ul class="mt-3 space-y-2 text-sm text-[#575651]">
                                    <li class="flex items-center justify-between border-b border-[#F0EEE8] py-2">
                                        <span>Email</span>
                                        <span class="font-medium text-[#161614]">type="email"</span>
                                    </li>
                                    <li class="flex items-center justify-between border-b border-[#F0EEE8] py-2">
                                        <span>Password</span>
                                        <span class="font-medium text-[#161614]">min 8 karakter</span>
                                    </li>
                                    <li class="flex items-center justify-between py-2">
                                        <span>Ulangi Password</span>
                                        <span class="font-medium text-[#161614]">password_confirmation</span>
                                    </li>
                                </ul>
                                <div class="mt-5">
                                    <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-lg bg-[#0F5C4D] px-4 text-sm font-semibold text-white hover:bg-[#0B463B]">
                                        Buka Halaman Daftar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="min-w-0 lg:col-span-6">
                        <h2 class="text-[clamp(1.5rem,2.6vw,2.1rem)] leading-tight font-semibold tracking-tight text-[#161614]">
                            Perlindungan bawaan Laravel Fortify tetap aktif.
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-[#575651] sm:text-base">
                            Walaupun tampilan form dibuat ringkas, validasi server dan pengelolaan sesi memakai mekanisme resmi Laravel Fortify tanpa mengurangi aspek keamanan dasar.
                        </p>
                        <ul class="mt-6 divide-y divide-[#E5E3DC] border-t border-b border-[#E5E3DC] text-sm text-[#161614]">
                            <li class="py-3">
                                Token CSRF aktif pada seluruh pengiriman form login, registrasi, dan keluar akun.
                            </li>
                            <li class="py-3">
                                Pembatasan percobaan login menjaga endpoint autentikasi dari permintaan berulang berlebihan.
                            </li>
                            <li class="py-3">
                                Password di-hash sebelum disimpan ke basis data dan rute dashboard diproteksi middleware auth.
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#E5E3DC] bg-white">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-5 py-6 text-sm text-[#575651] sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p class="font-medium text-[#161614]">{{ config('app.name', 'Laravel') }} (Laravel {{ app()->version() }})</p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center hover:text-[#161614]">Beranda</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center hover:text-[#161614]">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center hover:text-[#161614]">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center hover:text-[#161614]">Daftar</a>
                    @endauth
                </div>
            </div>
        </footer>
    </body>
</html>
