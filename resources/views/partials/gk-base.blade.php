<meta name="color-scheme" content="light dark">
@include('partials.gk-i18n')
<style>
    /* ---------- Tema: mengikuti pengaturan terang/gelap sistem (desktop/OS) ---------- */
    :root { color-scheme: light; --gk-bg: #fbf7f0; --gk-nav: rgba(255,255,255,.9); }
    @media (prefers-color-scheme: dark) {
        :root { color-scheme: dark; --gk-bg: #0d1514; --gk-nav: rgba(13,21,20,.88); }
        body { background-color: var(--gk-bg) !important; color: #e7eceb !important; }

        /* permukaan */
        .bg-white, .bg-gray-50, .bg-stone-50, .hover\:bg-white:hover { background-color: #15201f !important; }
        .bg-white\/90, .bg-\[\#fbf7f0\]\/90 { background-color: var(--gk-nav) !important; }
        .bg-\[\#fbf7f0\] { background-color: var(--gk-bg) !important; }
        .bg-slate-50, .bg-gray-100, .bg-stone-100, .bg-slate-100, .hover\:bg-slate-50:hover, .hover\:bg-gray-50:hover, .hover\:bg-stone-50:hover, .hover\:bg-slate-100:hover, .hover\:bg-gray-100:hover { background-color: #1c2928 !important; }
        .bg-slate-200, .hover\:bg-slate-200:hover { background-color: #2a3a39 !important; }
        .bg-teal-50, .bg-teal-50\/60, .bg-teal-100, .hover\:bg-teal-50:hover, .hover\:bg-teal-100:hover, .file\:bg-teal-50::file-selector-button { background-color: #12302d !important; }
        .bg-red-50, .bg-red-100, .hover\:bg-red-50:hover, .hover\:bg-red-100:hover, .bg-red-50\/40 { background-color: #3a1a1a !important; }
        .bg-green-50, .bg-green-100, .bg-emerald-50, .bg-emerald-100 { background-color: #12301f !important; }
        .bg-amber-50, .bg-amber-100, .bg-yellow-50, .bg-yellow-100, .bg-orange-100 { background-color: #38290f !important; }
        .bg-sky-50, .bg-sky-100, .bg-blue-50, .bg-indigo-50, .hover\:bg-blue-50:hover, .hover\:bg-blue-100:hover { background-color: #12283a !important; }
        .bg-rose-100 { background-color: #3a1a24 !important; }

        /* garis */
        .border-slate-100, .border-slate-200, .border-gray-100, .border-gray-200, .border-stone-100, .border-stone-200, .divide-slate-100 > :not([hidden]) ~ :not([hidden]), .divide-slate-200 > :not([hidden]) ~ :not([hidden]), .divide-gray-100 > :not([hidden]) ~ :not([hidden]), .md\:border-slate-100 { border-color: #2a3a39 !important; }
        .border-slate-300, .border-gray-300, .border-stone-300, .hover\:border-gray-300:hover { border-color: #3b4f4d !important; }
        .border-teal-100, .border-teal-200 { border-color: #1f4a45 !important; }
        .border-amber-200, .border-yellow-200 { border-color: #5c4519 !important; }
        .border-red-200, .border-red-400 { border-color: #6b2a2a !important; }
        .border-green-200 { border-color: #1f5236 !important; }
        .ring-slate-200, .ring-teal-50 { --tw-ring-color: #2a3a39 !important; }

        /* teks */
        .text-stone-800, .text-slate-900, .text-slate-800, .text-gray-900, .text-gray-800, .text-stone-700, .text-slate-700, .text-gray-700, .hover\:text-slate-800:hover, .hover\:text-gray-900:hover, .hover\:text-gray-800:hover, .hover\:text-gray-700:hover { color: #e7eceb !important; }
        .text-slate-600, .text-stone-600, .text-gray-600, .text-slate-500, .text-stone-500, .text-gray-500, .hover\:text-gray-500:hover { color: #a9b8b6 !important; }
        .text-slate-400, .text-stone-400, .text-gray-400 { color: #7d8f8d !important; }
        .text-teal-600, .text-teal-700, .text-teal-800, .text-teal-900, .hover\:text-teal-700:hover, .hover\:text-teal-800:hover, .hover\:text-teal-900:hover, .file\:text-teal-700::file-selector-button { color: #5eead4 !important; }
        .text-red-500, .text-red-600, .text-red-700, .text-red-800, .hover\:text-red-800:hover { color: #fca5a5 !important; }
        .text-green-600, .text-green-700, .text-green-800, .text-emerald-700 { color: #86efac !important; }
        .text-amber-600, .text-amber-700, .text-amber-800, .text-amber-900, .text-amber-900\/90, .text-yellow-700, .text-yellow-800, .text-orange-700 { color: #fcd34d !important; }
        .text-sky-700, .text-blue-600, .hover\:text-blue-800:hover, .text-indigo-700, .text-rose-700 { color: #93c5fd !important; }
        .gk-btn-gold, .bg-teal-700, .bg-teal-600, .bg-red-600, .bg-green-600 { color: #fff !important; }
        .bg-teal-700 { background-color: #0f766e !important; }

        /* kolom isian */
        input:not([type=checkbox]):not([type=radio]):not([type=file]):not([type=submit]):not([type=button]), select, textarea {
            background-color: #101a19 !important; color: #e7eceb !important; border-color: #3b4f4d;
        }
        input::placeholder, textarea::placeholder { color: #7d8f8d !important; }
        input:-webkit-autofill { -webkit-text-fill-color: #e7eceb; box-shadow: 0 0 0 40px #101a19 inset; }
        .gk-modal-backdrop, .bg-slate-900\/55 { background-color: rgba(0,0,0,.7) !important; }
        .shadow-sm, .shadow-lg, .shadow-xl, .shadow-2xl { --tw-shadow-color: rgba(0,0,0,.5); }
        img { filter: brightness(.92); }
    }

    /* ---------- Navbar: motion + penanda menu aktif hanya lewat teks ---------- */
    .gk-header { background: var(--gk-nav); view-transition-name: gk-header; animation: gk-nav-in .55s cubic-bezier(.2,.8,.2,1) both; }
    @keyframes gk-nav-in { from { opacity: 0; transform: translateY(-14px); } to { opacity: 1; transform: none; } }
    .gk-nav-link { position: relative; display: inline-flex; align-items: center; white-space: nowrap; padding: .5rem .125rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem; color: #57534e; transition: color .25s ease, transform .25s ease; }
    .gk-nav-link:hover { color: #0f766e; transform: translateY(-1px); }
    .gk-nav-link::after { content: ''; position: absolute; left: 0; right: 0; bottom: .15rem; height: 2px; border-radius: 2px; background: currentColor; transform: scaleX(0); transform-origin: left center; transition: transform .35s cubic-bezier(.2,.8,.2,1); }
    .gk-nav-link:hover::after { transform: scaleX(.45); }
    .gk-nav-link[aria-current="page"] { color: #0f766e; }
    .gk-nav-link[aria-current="page"]::after { transform: scaleX(1); view-transition-name: gk-nav-underline; }
    .gk-nav-link:focus-visible { outline: 2px solid #14b8a6; outline-offset: 2px; border-radius: 4px; }
    ::view-transition-group(gk-nav-underline) { animation-duration: .45s; animation-timing-function: cubic-bezier(.2,.8,.2,1); }
    .gk-nav-list { display: flex; flex-wrap: wrap; align-items: center; column-gap: 1.25rem; row-gap: 0; min-width: 0; }
    .gk-nav-drawer .gk-nav-link { align-self: flex-start; }
    .gk-nav-drawer { animation: gk-drawer-in .3s cubic-bezier(.2,.8,.2,1) both; }
    @keyframes gk-drawer-in { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: none; } }
    @media (prefers-color-scheme: dark) {
        .gk-nav-link { color: #a9b8b6; }
        .gk-nav-link:hover, .gk-nav-link[aria-current="page"] { color: #5eead4; }
    }
    @media (prefers-reduced-motion: reduce) {
        .gk-header, .gk-nav-drawer { animation: none; }
        .gk-nav-link, .gk-nav-link::after { transition: none; }
    }

    /* ---------- Validasi form ---------- */
    .gk-err { margin-top: .375rem; display: flex; align-items: flex-start; gap: .375rem; font-size: .75rem; font-weight: 600; line-height: 1.1rem; color: #dc2626; animation: gk-err-in .2s ease both; }
    .gk-err::before { content: '!'; flex: none; display: grid; place-items: center; width: .95rem; height: .95rem; margin-top: .05rem; border-radius: 9999px; background: currentColor; color: #fff; font-size: .65rem; font-weight: 800; }
    .gk-err > span { min-width: 0; }
    @keyframes gk-err-in { from { opacity: 0; transform: translateY(-3px); } to { opacity: 1; transform: none; } }
    [data-gk-invalid="true"] { border-color: #f87171 !important; }
    button[data-gk-disabled="true"], button:disabled[data-gk-submit] { opacity: .5; cursor: not-allowed; filter: grayscale(.2); transform: none !important; }
    input[data-gk-nominal]::-webkit-outer-spin-button, input[data-gk-nominal]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[data-gk-nominal] { -moz-appearance: textfield; appearance: textfield; }
    @media (prefers-color-scheme: dark) { .gk-err { color: #fca5a5; } }
</style>
<style>
    [x-cloak] { display: none !important; }
    body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    h1, h2, .gk-serif { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; font-weight: 800; letter-spacing: -0.02em; }
    .gk-gold { background: linear-gradient(135deg, #ffc2a8 0%, #ff8a65 50%, #ff6b4a 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .gk-btn-gold { background: linear-gradient(135deg, #ff9b7a 0%, #ff6b4a 100%); color: #fff; box-shadow: 0 6px 16px -6px rgba(255,107,74,.6); }
    .gk-btn-gold:hover { filter: brightness(1.05); transform: translateY(-1px); }
    button, a { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease, opacity .15s ease; }
    button:active { transform: scale(.97); }
    .gk-grow { animation: gk-grow 1.1s ease-out; }
    @keyframes gk-grow { from { width: 0 } }
    .gk-skeleton { animation: gk-pulse 1.4s ease-in-out infinite; }
    @keyframes gk-pulse { 0%,100% { opacity: 1 } 50% { opacity: .45 } }
    dialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(2px); }

    /* Transisi antarhalaman seperti pergantian slide (View Transitions API; browser lama memuat biasa) */
    @view-transition { navigation: auto; }
    .gk-header { view-transition-name: gk-header; }
    ::view-transition-old(root) { animation: gk-slide-out .32s cubic-bezier(.4, 0, .2, 1) both; }
    ::view-transition-new(root) { animation: gk-slide-in .5s cubic-bezier(.2, .8, .2, 1) both; }
    @keyframes gk-slide-out { to { opacity: 0; transform: translateX(-56px) scale(.99); } }
    @keyframes gk-slide-in { from { opacity: 0; transform: translateX(56px) scale(.99); } }

    /* Muncul bertahap saat di-scroll */
    .gk-reveal { opacity: 0; transform: translateY(22px); transition: opacity .7s ease, transform .7s cubic-bezier(.2, .8, .2, 1); transition-delay: var(--d, 0ms); }
    .gk-reveal.is-in { opacity: 1; transform: none; }

    @media (prefers-reduced-motion: reduce) {
        ::view-transition-old(root), ::view-transition-new(root) { animation: none; }
        .gk-reveal { opacity: 1; transform: none; transition: none; }
        .gk-grow, .gk-skeleton { animation: none; }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const els = document.querySelectorAll('.gk-reveal');
        if (!('IntersectionObserver' in window)) { els.forEach((e) => e.classList.add('is-in')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
        }, { threshold: 0.12 });
        els.forEach((e) => io.observe(e));
    });
</script>
