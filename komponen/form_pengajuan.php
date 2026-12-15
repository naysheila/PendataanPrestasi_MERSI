<?php
// Butuh: $data (nilai isian), $galat (array), $aksi (URL), $tombol (teks), $id_pengajuan (opsional)
$nilai = fn($k) => e($data[$k] ?? '');
$salah = fn($k) => isset($galat[$k]) ? ' salah' : '';
$pesan_galat = fn($k) => isset($galat[$k]) ? '<p class="galat">' . e($galat[$k]) . '</p>' : '';
$kategori_terpilih = $data['kategori'] ?? 'akademik';
?>
<section class="kartu kartu-form">
    <h2 class="judul-kartu"><i class="bi bi-trophy"></i> Form Pengajuan Prestasi</h2>

    <form action="<?= $aksi ?>" method="post" data-validasi novalidate>
        <?= input_csrf() ?>
        <?php if (!empty($id_pengajuan)): ?>
            <input type="hidden" name="id_pengajuan" value="<?= (int) $id_pengajuan ?>">
        <?php endif; ?>

        <div class="grid-form">
            <div class="kolom">
                <label for="judul">Judul Prestasi <span class="wajib">*</span></label>
                <input type="text" id="judul" name="judul" maxlength="255" class="<?= $salah('judul') ?>"
                       placeholder="Contoh: Juara 1 Lomba Karya Tulis Ilmiah Nasional" value="<?= $nilai('judul') ?>" required>
                <?= $pesan_galat('judul') ?>
            </div>

            <div class="kolom">
                <span class="label">Kategori <span class="wajib">*</span></span>
                <div class="pilihan-radio">
                    <?php foreach (KATEGORI as $k => $label): ?>
                        <label><input type="radio" name="kategori" value="<?= $k ?>" data-kategori
                                <?= $kategori_terpilih === $k ? 'checked' : '' ?> required> <?= $label ?></label>
                    <?php endforeach; ?>
                </div>
                <?= $pesan_galat('kategori') ?>
            </div>

            <div class="kolom">
                <label for="subkategori">Subkategori <span class="wajib">*</span></label>
                <select id="subkategori" name="subkategori" class="<?= $salah('subkategori') ?>" required
                        data-subkategori='<?= e(json_encode(SUBKATEGORI)) ?>' data-terpilih="<?= $nilai('subkategori') ?>">
                    <option value="">Pilih subkategori</option>
                </select>
                <?= $pesan_galat('subkategori') ?>
            </div>

            <div class="kolom">
                <label for="nama_kegiatan">Nama Kegiatan <span class="wajib">*</span></label>
                <input type="text" id="nama_kegiatan" name="nama_kegiatan" maxlength="255" class="<?= $salah('nama_kegiatan') ?>"
                       placeholder="Contoh: Lomba Karya Tulis Ilmiah (LKTI) Nasional 2024" value="<?= $nilai('nama_kegiatan') ?>" required>
                <?= $pesan_galat('nama_kegiatan') ?>
            </div>

            <div class="kolom">
                <label for="penyelenggara">Penyelenggara <span class="wajib">*</span></label>
                <input type="text" id="penyelenggara" name="penyelenggara" maxlength="150" class="<?= $salah('penyelenggara') ?>"
                       placeholder="Contoh: Kementerian Pendidikan Tinggi, Sains, dan Teknologi" value="<?= $nilai('penyelenggara') ?>" required>
                <?= $pesan_galat('penyelenggara') ?>
            </div>

            <div class="kolom">
                <label for="tanggal_kegiatan">Tanggal Kegiatan <span class="wajib">*</span></label>
                <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan" max="<?= date('Y-m-d') ?>"
                       class="<?= $salah('tanggal_kegiatan') ?>" value="<?= $nilai('tanggal_kegiatan') ?>" required>
                <?= $pesan_galat('tanggal_kegiatan') ?>
            </div>

            <div class="kolom">
                <label for="tingkat_kegiatan">Tingkat <span class="wajib">*</span></label>
                <select id="tingkat_kegiatan" name="tingkat_kegiatan" class="<?= $salah('tingkat_kegiatan') ?>" required>
                    <option value="">Pilih tingkat</option>
                    <?php foreach (TINGKAT as $k => $label): ?>
                        <option value="<?= $k ?>" <?= ($data['tingkat_kegiatan'] ?? '') === $k ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $pesan_galat('tingkat_kegiatan') ?>
            </div>

            <div class="kolom">
                <label for="capaian">Capaian <span class="wajib">*</span></label>
                <input type="text" id="capaian" name="capaian" maxlength="150" list="daftar-capaian" class="<?= $salah('capaian') ?>"
                       placeholder="Contoh: Juara I atau Finalis" value="<?= $nilai('capaian') ?>" required>
                <datalist id="daftar-capaian">
                    <option value="Juara I"><option value="Juara II"><option value="Juara III">
                    <option value="Juara Harapan"><option value="Finalis"><option value="Medali Emas">
                    <option value="Medali Perak"><option value="Medali Perunggu"><option value="Penghargaan Khusus">
                </datalist>
                <?= $pesan_galat('capaian') ?>
            </div>

            <div class="kolom">
                <label for="lokasi">Lokasi <em>(opsional)</em></label>
                <input type="text" id="lokasi" name="lokasi" maxlength="150" class="<?= $salah('lokasi') ?>"
                       placeholder="Contoh: Jakarta, Indonesia" value="<?= $nilai('lokasi') ?>">
                <?= $pesan_galat('lokasi') ?>
            </div>

            <div class="kolom">
                <label for="tautan_bukti">Tautan Bukti Prestasi/Rekognisi <em>(opsional)</em></label>
                <input type="url" id="tautan_bukti" name="tautan_bukti" maxlength="500" class="<?= $salah('tautan_bukti') ?>"
                       placeholder="Contoh: https://drive.google.com/..." value="<?= $nilai('tautan_bukti') ?>">
                <?= $pesan_galat('tautan_bukti') ?>
            </div>

            <div class="kolom lebar-penuh">
                <label for="deskripsi">Deskripsi <span class="wajib">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="<?= $salah('deskripsi') ?>" required
                          placeholder="Jelaskan secara singkat mengenai prestasi, kegiatan, dan peran Anda di dalamnya."><?= $nilai('deskripsi') ?></textarea>
                <?= $pesan_galat('deskripsi') ?>
            </div>
        </div>

        <div class="aksi-form">
            <a href="<?= url('mahasiswa/pengajuan.php') ?>" class="tombol tombol-garis">Batal</a>
            <button type="submit" class="tombol tombol-utama"><i class="bi bi-send-fill"></i> <?= e($tombol) ?></button>
        </div>
    </form>
</section>
