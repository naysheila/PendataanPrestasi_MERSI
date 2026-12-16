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

// Subkategori dinamis mengikuti kategori + opsi Lainnya
const sub = document.querySelector('[data-subkategori]');
if (sub) {
    const daftar = JSON.parse(sub.dataset.subkategori);
    const wadahLain = document.getElementById('wadah-subkategori-lainnya');
    const inputLain = document.getElementById('subkategori_lainnya');

    const cekLainnya = () => {
        if (!wadahLain || !inputLain) return;
        const pilihLain = sub.value === 'Lainnya';
        wadahLain.style.display = pilihLain ? '' : 'none';
        inputLain.required = pilihLain;
        if (!pilihLain) inputLain.value = '';
    };

    const isi = () => {
        const kategori = document.querySelector('[data-kategori]:checked')?.value;
        const opsiStandar = daftar[kategori] || [];
        let terpilih = sub.value || sub.dataset.terpilih || '';

        sub.length = 1;
        opsiStandar.forEach((nama) => sub.add(new Option(nama, nama, false, nama === terpilih)));

        // Jika nilai dari DB/form lama bukan opsi standar, otomatis pilih 'Lainnya'
        const isCustom = terpilih !== '' && terpilih !== 'Lainnya' && !opsiStandar.includes(terpilih);
        sub.add(new Option('Lainnya', 'Lainnya', false, terpilih === 'Lainnya' || isCustom));

        if (isCustom && inputLain && !inputLain.value) {
            inputLain.value = terpilih;
        }
        sub.dataset.terpilih = '';
        cekLainnya();
    };

    document.querySelectorAll('[data-kategori]').forEach((r) => r.addEventListener('change', isi));
    sub.addEventListener('change', cekLainnya);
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
