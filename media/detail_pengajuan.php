<?php
require __DIR__ . '/../pemeriksaan/cek_media.php';

$id = (int) ($_GET['id'] ?? 0);
$p  = ambil_pengajuan($db, $id);
if (!$p) {
    pesan('bahaya', 'Pengajuan tidak ditemukan.');
    alihkan('media/pengajuan.php');
}

$riwayat          = riwayat_pengajuan($db, $id);
$daftar_publikasi = publikasi_pengajuan($db, $id);

$judul = 'Pemeriksaan Pengajuan';
$aktif = 'pengajuan';
require __DIR__ . '/../komponen/kepala.php';
?>
<div class="kepala-halaman">
    <div>
        <h1><i class="bi bi-clipboard-check"></i> Detail &amp; Pemeriksaan</h1>
        <nav class="remah"><a href="<?= url('media/pengajuan.php') ?>">Daftar Pengajuan</a> <i class="bi bi-chevron-right"></i> <span>Detail</span></nav>
    </div>
</div>

<?php if ($p['status'] === 'tolak'): ?>
    <div class="alert alert-peringatan">Pengajuan ini ditolak dan menunggu perbaikan dari mahasiswa.</div>
<?php endif; ?>

<?php if ($p['status'] !== 'tolak'): ?>
<div class="<?= $p['status'] === 'terkirim' ? 'grid-2' : '' ?>">
    <?php if ($p['status'] === 'terkirim'): ?>
        <section class="kartu kartu-bahaya">
            <h2 class="judul-kartu"><i class="bi bi-x-circle"></i> Tolak Pengajuan</h2>
            <p class="redup">Gunakan jika data tidak lengkap atau tidak layak dipublikasikan.</p>
            <form action="<?= url('aksi/tolak_pengajuan.php') ?>" method="post" data-validasi novalidate
                  data-konfirmasi="Tolak pengajuan ini?">
                <?= input_csrf() ?>
                <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
                <div class="kolom">
                    <label for="catatan_tolak">Alasan penolakan <span class="wajib">*</span></label>
                    <textarea id="catatan_tolak" name="catatan" rows="4" required
                              placeholder="Contoh: Tautan bukti tidak dapat diakses, mohon perbarui."></textarea>
                </div>
                <button class="tombol tombol-bahaya"><i class="bi bi-x-lg"></i> Tolak</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="kartu kartu-sukses">
        <h2 class="judul-kartu"><i class="bi bi-megaphone"></i>
            <?= $p['status'] === 'terkirim' ? 'Publikasikan & Catat Tautan' : 'Tambah Tautan Publikasi' ?></h2>
        <p class="redup"><?= $p['status'] === 'terkirim'
            ? 'Setelah dipublikasikan di media resmi, catat tautannya. Status akan berubah menjadi Terbit.'
            : 'Prestasi sudah terbit. Tambahkan tautan jika dipublikasikan di media lain.' ?></p>
        <form action="<?= url('aksi/simpan_publikasi.php') ?>" method="post" data-validasi novalidate>
            <?= input_csrf() ?>
            <input type="hidden" name="id_pengajuan" value="<?= $id ?>">
            <div class="grid-form">
                <div class="kolom">
                    <label for="media_publikasi">Media publikasi <span class="wajib">*</span></label>
                    <select id="media_publikasi" name="media_publikasi" required>
                        <option value="">Pilih media</option>
                        <?php foreach (MEDIA as $k => $l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="kolom">
                    <label for="tanggal_publikasi">Tanggal publikasi <span class="wajib">*</span></label>
                    <input type="date" id="tanggal_publikasi" name="tanggal_publikasi" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="kolom lebar-penuh">
                    <label for="tautan_publikasi">URL publikasi <span class="wajib">*</span></label>
                    <input type="url" id="tautan_publikasi" name="tautan_publikasi" maxlength="500" required
                           placeholder="https://www.instagram.com/p/...">
                </div>
                <?php if ($p['status'] === 'terkirim'): ?>
                    <div class="kolom lebar-penuh">
                        <label for="catatan_terbit">Catatan <em>(opsional)</em></label>
                        <input type="text" id="catatan_terbit" name="catatan" placeholder="Catatan untuk mahasiswa">
                    </div>
                <?php endif; ?>
            </div>
            <button class="tombol tombol-sukses"><i class="bi bi-check-lg"></i> Simpan Publikasi</button>
        </form>
    </section>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../komponen/info_pengajuan.php'; ?>
<?php require __DIR__ . '/../komponen/kaki.php'; ?>
