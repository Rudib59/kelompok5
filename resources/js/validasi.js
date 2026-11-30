/**
 * Validasi form sisi klien (dwibahasa).
 *
 * - Aturan dibaca dari atribut HTML bawaan (required, minlength, maxlength, type=email/url, pattern)
 *   dan atribut data-v="aturan1|aturan2=arg" untuk aturan khusus:
 *     required | email | password | match=<nama_field> | min=N | max=N | digits=N | phone | url
 *     int=MIN,MAX | nominal (memakai data-min / data-max) | file=<KB>;<ext,ext>
 * - Teks pesan TIDAK ditulis di sini. Semuanya dari window.GK.dict (diisi server dari lang/id.json & lang/en.json).
 * - Pesan ikut berganti seketika saat bahasa diganti (event "gk:locale").
 * - Tombol submit nonaktif sampai semua input valid. Server tetap memvalidasi ulang.
 */

const G = () => window.GK;
const locale = () => G().locale;
const kamus = () => G().dict[locale()] || {};

export const tr = (kunci, params = {}) => {
    let teks = kamus()[kunci] ?? kunci;
    for (const [k, v] of Object.entries(params)) teks = teks.split(':' + k).join(v);
    return teks;
};
export const rupiah = (n) => 'Rp' + new Intl.NumberFormat(G().langTag[locale()]).format(Number(n) || 0);

const SKIP_TYPES = ['hidden', 'submit', 'button', 'reset', 'image', 'checkbox', 'radio', 'search'];
const EMAIL = /^[^\s@.][^\s@]*@[^\s@.]+(\.[^\s@.]+)*\.[^\s@.]{2,}$/;

/* ---------- aturan ---------- */
function aturanField(el) {
    const daftar = [];
    const tambah = (nama, arg) => { if (!daftar.some(([n]) => n === nama)) daftar.push([nama, arg]); };
    const data = (el.dataset.v || '').split('|').filter(Boolean);
    const eksplisit = data.map((d) => d.split('=')[0]);

    if (el.hasAttribute('required') || eksplisit.includes('required')) tambah('required');
    data.forEach((d) => { const [n, ...sisa] = d.split('='); if (n !== 'required') tambah(n, sisa.join('=')); });

    if (el.type === 'email') tambah('email');
    if (el.type === 'url') tambah('url');
    if (el.getAttribute('minlength') && !eksplisit.includes('digits')) tambah('min', el.getAttribute('minlength'));
    if (el.getAttribute('maxlength') && !eksplisit.includes('digits')) tambah('max', el.getAttribute('maxlength'));
    if (el.type === 'number' && !eksplisit.includes('int')) tambah('range', `${el.min},${el.max}`);
    if (el.getAttribute('pattern') && !eksplisit.some((e) => ['digits', 'phone'].includes(e))) tambah('pattern', el.getAttribute('pattern'));
    return daftar;
}

/** Mengembalikan null bila valid, atau {kunci, params}. */
function periksa(el, form) {
    const aturan = aturanField(el);
    const adaWajib = aturan.some(([n]) => n === 'required');
    const mentah = el.type === 'file' ? '' : String(el.value ?? '');
    const isi = mentah.trim();
    const berkas = el.type === 'file' ? el.files : null;

    // wajib
    if (adaWajib) {
        if (el.type === 'file' ? !berkas.length : el.tagName === 'SELECT' ? isi === '' : isi === '') {
            if (el.tagName === 'SELECT') return { kunci: 'validasi.pilih' };
            return { kunci: mentah.length > 0 ? 'validasi.spasi' : 'validasi.wajib' };
        }
    }
    const kosong = el.type === 'file' ? !berkas.length : isi === '';
    if (kosong) return null; // opsional dan kosong

    for (const [nama, arg] of aturan) {
        switch (nama) {
            case 'email':
                if (!EMAIL.test(isi) || isi.includes('..')) return { kunci: 'validasi.email' };
                break;
            case 'url': {
                let ok = false;
                try { const u = new URL(isi); ok = ['http:', 'https:'].includes(u.protocol) && u.hostname.includes('.'); } catch (_) { /* tidak valid */ }
                if (!ok) return { kunci: 'validasi.url' };
                break;
            }
            case 'password':
                if (mentah.length < 8) return { kunci: 'validasi.sandi_min', params: { min: 8 } };
                if (!/\p{L}/u.test(mentah) || !/\d/.test(mentah)) return { kunci: 'validasi.sandi_kombinasi' };
                break;
            case 'match': {
                const lain = form.elements[arg];
                if (lain && lain.value !== el.value) return { kunci: 'validasi.konfirmasi' };
                break;
            }
            case 'min':
                if ([...isi].length < Number(arg)) return { kunci: 'validasi.min', params: { min: arg } };
                break;
            case 'max':
                if ([...isi].length > Number(arg)) return { kunci: 'validasi.maks', params: { max: arg } };
                break;
            case 'digits':
                if (!/^\d+$/.test(isi) || isi.length !== Number(arg)) return { kunci: 'validasi.digits', params: { n: arg } };
                break;
            case 'phone':
                if (!/^\d{10,15}$/.test(isi)) return { kunci: 'validasi.telepon' };
                break;
            case 'int': {
                const [lo, hi] = arg.split(',').map(Number);
                if (!/^\d+$/.test(isi)) return { kunci: 'validasi.angka' };
                if (Number(isi) < lo || Number(isi) > hi) return { kunci: 'validasi.rentang', params: { min: lo, max: hi } };
                break;
            }
            case 'range': {
                const [lo, hi] = arg.split(',');
                const n = Number(isi);
                if (Number.isNaN(n)) return { kunci: 'validasi.angka' };
                if ((lo !== '' && n < Number(lo)) || (hi !== '' && n > Number(hi))) return { kunci: 'validasi.rentang', params: { min: lo, max: hi } };
                break;
            }
            case 'nominal': {
                const lo = Number(el.dataset.min ?? 1);
                const hi = Number(el.dataset.max ?? Number.MAX_SAFE_INTEGER);
                if (!/^\d+$/.test(isi)) return { kunci: 'validasi.nominal_angka' };
                const n = Number(isi);
                if (n <= 0) return { kunci: 'validasi.nominal_positif' };
                if (n < lo || n > hi) return { kunci: 'validasi.nominal_rentang', params: { min: lo, max: hi }, uang: true };
                break;
            }
            case 'pattern':
                try { if (!new RegExp('^(?:' + arg + ')$', 'u').test(isi)) return { kunci: 'validasi.format' }; } catch (_) { /* pola tidak valid: abaikan */ }
                break;
            case 'file': {
                const [kb, ext] = arg.split(';');
                const boleh = (ext || '').split(',').filter(Boolean);
                for (const f of berkas) {
                    const e = (f.name.split('.').pop() || '').toLowerCase();
                    if (boleh.length && !boleh.includes(e)) return { kunci: 'validasi.file_tipe', params: { tipe: boleh.map((x) => x.toUpperCase()).join(', ') } };
                    if (kb && f.size > Number(kb) * 1024) return { kunci: 'validasi.file_ukuran', params: { mb: Math.round(Number(kb) / 1024 * 10) / 10 } };
                }
                break;
            }
        }
    }
    return null;
}

/* ---------- tampilan galat ---------- */
function kotakGalat(el) {
    if (el._gkBox) return el._gkBox;
    const host = el.closest('[data-gk-field]') || el.closest('label') || el.parentElement;
    const p = document.createElement('p');
    p.className = 'gk-err';
    p.id = 'gk-err-' + (el.name || el.id || Math.random().toString(36).slice(2));
    p.setAttribute('role', 'alert');
    p.hidden = true;
    p.innerHTML = '<span></span>';
    host.appendChild(p);
    el._gkBox = p;
    el._gkHost = host;
    return p;
}

function sembunyikanGalatServer(el) {
    kotakGalat(el);
    el._gkHost.querySelectorAll('p[role="alert"]:not(.gk-err), p[id$="-galat"]:not(.gk-err)').forEach((p) => { p.dataset.gkHidden = ''; });
}

function render(el) {
    const box = kotakGalat(el);
    const g = el._gkGalat;
    const tampil = !!g && (el._gkTouched || el.form?._gkCoba);
    if (tampil) {
        const params = { ...(g.params || {}) };
        if (g.uang) { params.min = rupiah(params.min); params.max = rupiah(params.max); }   // format uang mengikuti bahasa aktif saat ditampilkan
        box.querySelector('span').textContent = tr(g.kunci, params);
        box.hidden = false;
        el.setAttribute('aria-invalid', 'true');
        el.setAttribute('aria-describedby', box.id);
        el.dataset.gkInvalid = 'true';
    } else {
        box.hidden = true;
        el.removeAttribute('aria-invalid');
        if (el.getAttribute('aria-describedby') === box.id) el.removeAttribute('aria-describedby');
        delete el.dataset.gkInvalid;
    }
}

/* ---------- form ---------- */
const fieldsOf = (form) => [...form.elements].filter((el) =>
    ['INPUT', 'SELECT', 'TEXTAREA'].includes(el.tagName) && !SKIP_TYPES.includes(el.type) && !el.disabled && !('gkSkip' in el.dataset) && aturanField(el).length);

const tombolSubmit = (form) => [...form.querySelectorAll('button[type="submit"], button:not([type])')].filter((b) => !('gkKeep' in b.dataset));

export function validasiForm(form, { render: tampil = true } = {}) {
    let valid = true;
    for (const el of fieldsOf(form)) {
        el._gkGalat = periksa(el, form);
        if (el._gkGalat) valid = false;
        if (tampil) render(el);
    }
    // field konfirmasi bergantung pada field lain
    for (const b of tombolSubmit(form)) {
        b.disabled = !valid;
        b.dataset.gkSubmit = '';
        b.setAttribute('aria-disabled', String(!valid));
    }
    form._gkValid = valid;
    return valid;
}

function siapkan(form) {
    if (form._gkSiap || (form.getAttribute('method') || '').toLowerCase() === 'get') return;
    if (!fieldsOf(form).length) return;
    form._gkSiap = true;
    form.noValidate = true;
    fieldsOf(form).forEach((el) => kotakGalat(el));
    validasiForm(form);

    form.addEventListener('submit', (e) => {
        form._gkCoba = true;
        if (!validasiForm(form)) {
            e.preventDefault();
            e.stopImmediatePropagation();
            const pertama = fieldsOf(form).find((el) => el._gkGalat);
            pertama?.focus();
        }
    }, true);
}

function bawaanEvent(e) {
    const el = e.target;
    const form = el.form;
    if (!form || !form._gkSiap || !fieldsOf(form).includes(el)) return;
    if (e.type === 'input' || e.type === 'change') {
        sembunyikanGalatServer(el);
        if (el.type === 'email' && e.type === 'change') el.value = el.value.trim().toLowerCase();
        if (e.type === 'input' && (el.value !== '' || el._gkTouched)) el._gkTouched = true;
        if (e.type === 'change') el._gkTouched = true;
    }
    if (e.type === 'blur') el._gkTouched = true;
    validasiForm(form);
}

/* ---------- ganti bahasa: pesan berganti seketika, isian dipertahankan ---------- */
const KUNCI_DRAFT = 'gk-draft:' + location.pathname + location.search;

function simpanDraft() {
    try {
        const data = [...document.forms].map((f) => Object.fromEntries(
            [...f.elements].filter((el) => el.name && ['INPUT', 'TEXTAREA', 'SELECT'].includes(el.tagName)
                && !['password', 'file', 'hidden', 'checkbox', 'radio', 'submit', 'button'].includes(el.type)
                && !/password|sandi|kode/.test(el.name)).map((el) => [el.name, el.value])));
        sessionStorage.setItem(KUNCI_DRAFT, JSON.stringify({ t: Date.now(), data }));
    } catch (_) { /* penyimpanan tidak tersedia */ }
}

function pulihkanDraft() {
    try {
        const mentah = sessionStorage.getItem(KUNCI_DRAFT);
        if (!mentah) return;
        sessionStorage.removeItem(KUNCI_DRAFT);
        const { t, data } = JSON.parse(mentah);
        if (Date.now() - t > 60000) return;
        [...document.forms].forEach((f, i) => {
            Object.entries(data[i] || {}).forEach(([nama, nilai]) => {
                const el = f.elements[nama];
                if (el && el.value === '' && nilai !== '') { el.value = nilai; el.dispatchEvent(new Event('input', { bubbles: true })); }
            });
        });
    } catch (_) { /* abaikan */ }
}

function renderSemua() {
    document.querySelectorAll('form').forEach((f) => { if (f._gkSiap) fieldsOf(f).forEach(render); });
}

function pasangGantiBahasa() {
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[data-gk-lang]');
        if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey) return;
        const baru = a.dataset.gkLang;
        if (!G().dict[baru] || baru === locale()) return;
        e.preventDefault();
        G().locale = baru;
        document.documentElement.lang = baru;
        window.dispatchEvent(new CustomEvent('gk:locale', { detail: { locale: baru } }));
        renderSemua();
        simpanDraft();
        setTimeout(() => { location.href = a.href; }, 80);
    });
    window.addEventListener('gk:locale', renderSemua);
}

export function mulaiValidasi() {
    window.GK.tr = tr;
    window.GK.rp = rupiah;
    window.GK.reset = (form) => {
        if (!form) return;
        form._gkSiap || siapkan(form);
        form._gkCoba = false;
        fieldsOf(form).forEach((el) => { el._gkTouched = false; });
        validasiForm(form);
    };
    window.GK.revalidate = (form) => { if (form) { form._gkSiap || siapkan(form); validasiForm(form); } };

    ['input', 'change', 'blur'].forEach((n) => document.addEventListener(n, bawaanEvent, true));
    pasangGantiBahasa();

    const init = () => { pulihkanDraft(); document.querySelectorAll('form').forEach(siapkan); };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
    document.addEventListener('alpine:initialized', () => document.querySelectorAll('form').forEach((f) => { siapkan(f); if (f._gkSiap) validasiForm(f, { render: false }); }));
}
