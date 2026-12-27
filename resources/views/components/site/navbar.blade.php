@php
    $name = setting('site_name', 'Abbad Nailun Nabhan');
    $wa = setting('whatsapp_url', 'https://wa.me/6285694595270');
    $ig = setting('instagram_url', 'https://instagram.com/abdnbhn');
    $github = setting('github_url', 'https://github.com/nailzen014-collab');
@endphp

{{--
    Navbar publik:
    - melayang (floating) dengan latar glass, makin solid saat di-scroll
    - penanda halaman aktif berupa pill merah
    - menu hamburger di layar kecil (Alpine.js)

    Status "scrolled" hanya diubah saat nilainya berpindah (di bawah 20px),
    bukan setiap event scroll, supaya Alpine tidak memicu render ulang
    navbar di setiap frame gulir. Debounce 50ms cukup halus untuk transisi
    latar, dan statusnya tetap berpindah tepat saat melewati batas 20px.
--}}
<header x-data="{ open: false, scrolled: false, touchStartX: null, touchStartY: null }"
    x-init="$nextTick(() => scrolled = window.scrollY > 20)"
    @scroll.window.debounce.50ms="scrolled = window.scrollY > 20"
    @keydown.escape.window="open = false"
    class="nav-enter fixed inset-x-0 top-0 z-50 px-4 pt-3 sm:px-6 sm:pt-4">

    <nav class="container-page !max-w-6xl h-16 transition-[background-color,border-color,box-shadow,border-radius] duration-500 ease-smooth"
        :class="scrolled
            ? 'rounded-2xl border border-line-soft bg-ink/70 shadow-card-lg backdrop-blur-2xl'
            : 'rounded-full border border-transparent bg-transparent'"
        aria-label="Navigasi utama">

        <div class="flex h-full items-center justify-between gap-4 px-3 sm:px-5">
            <a href="{{ route('home') }}" data-site-logo @click="open = false" class="group flex min-w-0 items-center gap-2.5">
                <span class="relative inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-primary-dark shadow-glow-soft transition duration-500 group-hover:scale-105">
                    <x-application-logo class="h-7 w-7" />
                </span>
                <span class="truncate font-display text-lg font-bold tracking-tight text-text">
                    {{ $name }}<span class="text-primary">.</span>
                </span>
            </a>

            {{-- Menu desktop --}}
            <ul class="hidden items-center gap-1 rounded-full border border-line-soft bg-surface/60 p-1 md:flex">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}"
                            @class([
                                'block rounded-full px-4 py-1.5 text-sm font-medium transition duration-300 hover:-translate-y-0.5 active:scale-95',
                                'bg-primary text-gold-soft shadow-glow-soft' => $active,
                                'text-muted hover:bg-surface-2 hover:text-text' => ! $active,
                            ])
                            @if ($active) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="hidden shrink-0 items-center gap-2 md:flex">
                <x-ui.theme-toggle class="!h-9 !w-9" />
                <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="icon-button group !h-9 !w-9" aria-label="GitHub">
                    <x-icon name="github" class="h-4 w-4 transition-transform duration-300 group-hover:scale-110" />
                </a>
                <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="icon-button group !h-9 !w-9" aria-label="Instagram">
                    <x-icon name="instagram" class="h-4 w-4 transition-transform duration-300 group-hover:scale-110" />
                </a>
            </div>

            {{-- Tombol hamburger (mobile) --}}
            <button type="button" @click="open = !open" class="icon-button relative !h-10 !w-10 flex-shrink-0 md:hidden"
                :aria-expanded="open" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <x-icon name="menu" x-show="!open" x-transition.opacity.duration.150ms />
                <x-icon name="close" x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute" />
            </button>
        </div>
    </nav>

    {{-- Menu mobile sebagai bottom sheet; dapat ditutup dengan geser horizontal. --}}
    <div x-show="open" x-cloak x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[70] bg-ink/65 backdrop-blur-sm md:hidden"
        @click.self="open = false">
        <section id="mobile-menu" x-show="open" x-transition:enter="transition ease-smooth duration-300"
            x-transition:enter-start="translate-y-full opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-smooth duration-200"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-full opacity-0"
            class="absolute inset-x-0 bottom-0 max-h-[82dvh] overflow-y-auto rounded-t-[2rem] border border-line-soft bg-ink/95 px-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] pt-3 shadow-card-lg backdrop-blur-2xl"
            role="dialog" aria-modal="true" aria-label="Navigasi"
            x-effect="if (open) $nextTick(() => $refs.mobileMenuClose?.focus())"
            @keydown.tab="
                const focusable = [...$el.querySelectorAll('a[href], button:not([disabled])')];
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                if ($event.shiftKey && document.activeElement === first) {
                    $event.preventDefault();
                    last.focus();
                } else if (!$event.shiftKey && document.activeElement === last) {
                    $event.preventDefault();
                    first.focus();
                }
            ">
            <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-muted/40"
                @touchstart.passive="touchStartX = $event.changedTouches[0].screenX; touchStartY = $event.changedTouches[0].screenY"
                @touchend="if (touchStartX !== null && (Math.abs($event.changedTouches[0].screenX - touchStartX) > 70 || $event.changedTouches[0].screenY - touchStartY > 70)) open = false; touchStartX = null; touchStartY = null"
                aria-hidden="true"></div>

            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-display text-lg font-semibold text-text">Jelajahi halaman</h2>
                <button type="button" @click="open = false" class="icon-button !h-9 !w-9"
                    x-ref="mobileMenuClose" aria-label="Tutup menu navigasi">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>

            <ul class="grid grid-cols-2 gap-2">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <li>
                    <a href="{{ route($item['route']) }}"
                        @click="open = false"
                        style="animation-delay: {{ 30 + $loop->index * 45 }}ms"
                        @class([
                            'animate-fade-up block rounded-xl px-4 py-3 text-sm font-medium transition duration-300 active:scale-[0.99]',
                            'bg-primary/20 text-gold-soft' => $active,
                            'bg-surface/70 text-muted hover:bg-surface-2 hover:text-text' => ! $active,
                        ])>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach

            <li class="col-span-2 animate-fade-up pt-2" style="animation-delay: 360ms">
                <x-ui.button :href="$wa" icon="whatsapp" class="w-full" target="_blank" rel="noopener noreferrer">
                    Hubungi via WhatsApp
                </x-ui.button>
            </li>

            <li class="col-span-2 flex animate-fade-up items-center gap-2 pt-2" style="animation-delay: 400ms">
                <x-ui.theme-toggle class="!h-9 !w-9" />
                <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="icon-button group" aria-label="GitHub">
                    <x-icon name="github" class="transition-transform duration-300 group-hover:scale-110" />
                </a>
                <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="icon-button group" aria-label="Instagram">
                    <x-icon name="instagram" class="transition-transform duration-300 group-hover:scale-110" />
                </a>
            </li>
            </ul>
        </section>
    </div>

    <nav aria-label="Navigasi cepat" class="mobile-bottom-nav">
        <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>
            <x-icon name="home" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('portofolio') }}" @if (request()->routeIs('portofolio*')) aria-current="page" @endif>
            <x-icon name="folder" />
            <span>Portofolio</span>
        </a>
        <a href="{{ route('blog') }}" @if (request()->routeIs('blog*')) aria-current="page" @endif>
            <x-icon name="document" />
            <span>Blog</span>
        </a>
        <a href="{{ route('kontak') }}" @if (request()->routeIs('kontak')) aria-current="page" @endif>
            <x-icon name="mail" />
            <span>Kontak</span>
        </a>
        <button type="button" @click="open = true" :aria-expanded="open" aria-controls="mobile-menu">
            <x-icon name="menu" />
            <span>Lainnya</span>
        </button>
    </nav>
</header>