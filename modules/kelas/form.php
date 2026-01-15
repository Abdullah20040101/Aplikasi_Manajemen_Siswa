<?php
// Cek apakah ini edit atau tambah
$id = $_GET['id'] ?? '';
$data = null;
if($id) {
    $q = mysqli_query($koneksi, "SELECT * FROM kelas WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
}
// Ambil data guru untuk dropdown wali kelas
$guru = mysqli_query($koneksi, "SELECT * FROM guru");
?>
<div class="content-header"><h1 class="m-0"><?= $id ? 'Edit' : 'Tambah' ?> Kelas</h1></div>
<section class="content">
    <div class="card card-primary">
        <form action="modules/kelas/proses.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">
            <div class="card-body">
                <div class="form-group">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="form-control" value="<?= $data['nama_kelas'] ?? '' ?>" required placeholder="Contoh: X-RPL-1">
                </div>
                <div class="form-group">
                    <label>Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control" value="<?= $data['kapasitas'] ?? '30' ?>" required>
                </div>
                <div class="form-group">
                    <label>Wali Kelas</label>
                    <select name="wali_kelas_id" class="form-control">
                        <option value="">-- Pilih Guru --</option>
                        <?php while($g = mysqli_fetch_assoc($guru)): ?>
                            <option value="<?= $g['id'] ?>" <?= ($data && $data['wali_kelas_id'] == $g['id']) ? 'selected' : '' ?>>
                                <?= $g['nama_lengkap'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="<?= $id ? 'update' : 'simpan' ?>" class="btn btn-primary">Simpan</button>
                <a href="main.php?page=kelas" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</section>