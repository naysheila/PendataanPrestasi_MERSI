// Sidebar di layar kecil
const sidebar = document.getElementById('sidebar');
document.querySelector('[data-buka-sidebar]')?.addEventListener('click', () => sidebar.classList.add('buka'));
document.querySelector('[data-tutup-sidebar]')?.addEventListener('click', () => sidebar.classList.remove('buka'));

// Tutup pesan
document.querySelectorAll('[data-tutup-alert]').forEach((b) =>
    b.addEventListener('click', () => b.parentElement.remove()));

// Tampilkan/sembunyikan password
document.querySelectorAll('[data-lihat-sandi]').forEach((b) => {
    b.addEventListener('click', () => {
        const input = b.parentElement.querySelector('input');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        b.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        b.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
});

// Konfirmasi password harus sama (data-cocok="id kolom password")
document.querySelectorAll('[data-cocok]').forEach((ulang) => {
    const asli = document.getElementById(ulang.dataset.cocok);
    const cek = () => ulang.setCustomValidity(
        ulang.value && ulang.value !== asli.value ? 'Konfirmasi password tidak sama.' : '');
    ulang.addEventListener('input', cek);
    asli.addEventListener('input', cek);
});

// Subkategori dinamis mengikuti kategori
const sub = document.querySelector('[data-subkategori]');
if (sub) {
    const daftar = JSON.parse(sub.dataset.subkategori);
    const isi = () => {
        const kategori = document.querySelector('[data-kategori]:checked')?.value;
        const terpilih = sub.value || sub.dataset.terpilih;
        sub.length = 1;
        (daftar[kategori] || []).forEach((nama) => sub.add(new Option(nama, nama, false, nama === terpilih)));
        sub.dataset.terpilih = '';
    };
    document.querySelectorAll('[data-kategori]').forEach((r) => r.addEventListener('change', isi));
    isi();
}

// Validasi bawaan browser + pesan galat di bawah kolom
document.querySelectorAll('form[data-validasi]').forEach((form) => {
    form.addEventListener('submit', (ev) => {
        form.querySelectorAll('.galat[data-js]').forEach((g) => g.remove());
        form.querySelectorAll('.salah').forEach((el) => el.classList.remove('salah'));
        if (form.checkValidity()) return;
        ev.preventDefault();
        ev.stopImmediatePropagation();
        form.querySelectorAll(':invalid').forEach((input) => {
            if (input.type === 'radio' || input.tagName === 'FORM') return;
            const wadah = input.closest('.grup-input') || input;
            wadah.classList.add('salah');
            const p = document.createElement('p');
            p.className = 'galat';
            p.dataset.js = '1';
            p.textContent = input.validationMessage;
            (input.closest('.kolom') || wadah.parentElement).appendChild(p);
        });
        form.querySelector(':invalid')?.focus();
    });
});

// Konfirmasi sebelum aksi penting (hapus, tolak)
document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
    form.addEventListener('submit', (ev) => {
        if (!ev.defaultPrevented && !confirm(form.dataset.konfirmasi)) ev.preventDefault();
    });
});
