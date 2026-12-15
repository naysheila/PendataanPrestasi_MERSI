<?php
require __DIR__ . '/pemeriksaan/cek_autentikasi.php';

$st = $db->prepare('SELECT nama_lengkap, nomor_identitas, surel, peran, dibuat_pada FROM pengguna WHERE id_pengguna = ?');
$st->bind_param('i', $pengguna['id']);
$st->execute();
$akun = $st->get_result()->fetch_assoc();

$judul = 'Profil';
$aktif = 'profil';
require __DIR__ . '/komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-person"></i> Profil Saya</h1>
        <p>Data akun dan pengaturan password.</p>
    </div>
</div>

<div class="grid-2">
    <section class="kartu">
        <h2 class="judul-kartu">Data Akun</h2>
        <dl class="daftar-detail">
            <dt>Nama lengkap</dt><dd><?= e($akun['nama_lengkap']) ?></dd>
            <?php if ($akun['nomor_identitas']): ?>
                <dt>NIM</dt><dd><?= e($akun['nomor_identitas']) ?></dd>
            <?php endif; ?>
            <dt>Email</dt><dd><?= e($akun['surel']) ?></dd>
            <dt>Peran</dt><dd><?= $akun['peran'] === 'media' ? 'Tim Media' : 'Mahasiswa' ?></dd>
            <dt>Terdaftar</dt><dd><?= tgl($akun['dibuat_pada'], true) ?></dd>
        </dl>

        <form action="<?= url('aksi/ubah_profil.php') ?>" method="post" data-validasi novalidate>
            <?= input_csrf() ?>
            <input type="hidden" name="jenis" value="nama">
            <div class="kolom">
                <label for="nama_lengkap">Ubah nama lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="150" value="<?= e($akun['nama_lengkap']) ?>" required>
            </div>
            <button class="tombol tombol-utama"><i class="bi bi-save"></i> Simpan Nama</button>
        </form>
    </section>

    <section class="kartu">
        <h2 class="judul-kartu">Ganti Password</h2>
        <form action="<?= url('aksi/ubah_profil.php') ?>" method="post" data-validasi novalidate>
            <?= input_csrf() ?>
            <input type="hidden" name="jenis" value="sandi">
            <div class="kolom">
                <label for="sandi_lama">Password lama</label>
                <input type="password" id="sandi_lama" name="sandi_lama" required autocomplete="current-password">
            </div>
            <div class="kolom">
                <label for="sandi_baru">Password baru</label>
                <input type="password" id="sandi_baru" name="sandi_baru" minlength="8" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            </div>
            <div class="kolom">
                <label for="konfirmasi_sandi">Konfirmasi password baru</label>
                <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" data-cocok="sandi_baru" required autocomplete="new-password">
            </div>
            <button class="tombol tombol-utama"><i class="bi bi-key"></i> Ganti Password</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/komponen/kaki.php'; ?>
