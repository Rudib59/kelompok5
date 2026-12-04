<footer class="mt-12 bg-teal-950 text-teal-100/80">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="border-b border-teal-800/60 pb-8">
            <div class="flex items-center gap-2.5">
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-gradient-to-br from-orange-400 to-rose-500 text-white shadow-sm">
                    <x-icon name="heart" class="h-4 w-4" />
                </span>
                <span class="gk-serif text-xl font-extrabold text-white">GalangKita</span>
            </div>
            <p class="mt-3 text-lg font-extrabold text-white">{{ __('Kebaikan dimulai dari kita.') }}</p>
            <p class="mt-1 max-w-2xl text-sm text-teal-100/70">
                {{ __('Bersama GalangKita, hadirkan harapan dan bantu sesama melalui penggalangan dana yang transparan dan terpercaya.') }}
            </p>
        </div>

        <div class="grid gap-8 border-b border-teal-800/60 py-8 sm:grid-cols-3">
            <div>
                <h3 class="text-sm font-bold text-white">{{ __('Jelajahi') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('beranda') }}" class="transition hover:text-white">{{ __('Beranda') }}</a></li>
                    <li><a href="{{ route('kampanye.index') }}" class="transition hover:text-white">{{ __('Semua Kampanye') }}</a></li>
                    <li><a href="{{ route('tentang') }}" class="transition hover:text-white">{{ __('Tentang Kami') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">{{ __('Bantuan') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('tentang') }}" class="transition hover:text-white">{{ __('Cara Berdonasi') }}</a></li>
                    <li><a href="{{ route('tentang') }}" class="transition hover:text-white">{{ __('Cara Menggalang Dana') }}</a></li>
                    <li><a href="mailto:{{ config('galangkita.contact_email') ?: 'alirudi355@gmail.com' }}" class="transition hover:text-white">{{ __('Hubungi Kami') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">{{ __('Informasi') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li class="flex items-center gap-2">
                        <x-icon name="mail" class="h-4 w-4 text-orange-300" />
                        <a href="mailto:{{ config('galangkita.contact_email') ?: 'alirudi355@gmail.com' }}" class="transition hover:text-white">
                            {{ config('galangkita.contact_email') ?: 'alirudi355@gmail.com' }}
                        </a>
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="globe" class="h-4 w-4 text-orange-300" />
                        <span>Indonesia</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-orange-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                        </svg>
                        <a href="https://www.instagram.com/galang.kita?lqvp=MXhldGRoa3RpMnU3MQ==" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">
                            Instagram(GalangKita)
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-6 text-center text-xs text-teal-100/60">
            <p>&copy; {{ date('Y') }} GalangKita. {{ __('Seluruh hak cipta dilindungi.') }}</p>
        </div>
    </div>
</footer>
