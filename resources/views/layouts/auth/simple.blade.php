@props([
    'title' => null,
    'lang' => null,
])
<!DOCTYPE html>
<html lang="{{ $lang ?? str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#F8F7F4] text-[#161614] antialiased dark:bg-[#111210] dark:text-[#F5F4F0]">
        <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

        <div class="flex min-h-svh flex-col">
            <header class="border-b border-[#E5E3DC] bg-white/85 dark:border-[#2E302C] dark:bg-[#181917]/90">
                <div class="mx-auto flex w-full max-w-5xl items-center justify-between gap-4 px-5 py-3.5 sm:px-8">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex min-h-11 items-center gap-2.5 text-base font-semibold tracking-tight text-[#161614] dark:text-[#F5F4F0]"
                        wire:navigate
                    >
                        <span class="flex size-8 items-center justify-center rounded-lg bg-[#0F5C4D] text-white dark:bg-[#4DB69E] dark:text-[#111210]">
                            <x-app-logo-icon class="size-4 fill-current" aria-hidden="true" />
                        </span>
                        <span>{{ config('app.name', 'Laravel') }}</span>
                    </a>

                    <nav aria-label="Tautan autentikasi" class="flex items-center gap-2 sm:gap-3">
                        <a
                            href="{{ route('home') }}"
                            class="inline-flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium text-[#575651] transition-colors hover:bg-[#EFECE4] hover:text-[#161614] dark:text-[#B2B0A8] dark:hover:bg-[#242622] dark:hover:text-[#F5F4F0]"
                            wire:navigate
                        >
                            Beranda
                        </a>
                        @if (request()->routeIs('login'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex min-h-11 items-center rounded-lg border border-[#78756E] bg-white px-4 text-sm font-medium text-[#161614] transition-colors hover:bg-[#F3F1EB] dark:border-[#8A8880] dark:bg-[#1F201D] dark:text-[#F5F4F0] dark:hover:bg-[#2B2D29]"
                                wire:navigate
                            >
                                Daftar
                            </a>
                        @elseif (request()->routeIs('register'))
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-11 items-center rounded-lg border border-[#78756E] bg-white px-4 text-sm font-medium text-[#161614] transition-colors hover:bg-[#F3F1EB] dark:border-[#8A8880] dark:bg-[#1F201D] dark:text-[#F5F4F0] dark:hover:bg-[#2B2D29]"
                                wire:navigate
                            >
                                Masuk
                            </a>
                        @endif
                    </nav>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex flex-1 items-center justify-center px-5 py-10 sm:px-8 sm:py-14">
                <div class="w-full max-w-md rounded-xl border border-[#E5E3DC] bg-white p-6 shadow-xs sm:p-8 dark:border-[#2E302C] dark:bg-[#181917]">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
