<?php
$id = $_GET['id'] ?? '';
$data = null;
if($id) {
    $q = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
}
// Ambil data kelas untuk dropdown
$kelas = mysqli_query($koneksi, "SELECT * FROM kelas");
?>
<div class="content-header"><h1 class="m-0"><?= $id ? 'Edit' : 'Tambah' ?> Siswa</h1></div>
<section class="content">
    <div class="card card-info">
        <form action="modules/siswa/proses.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">
            <input type="hidden" name="foto_lama" value="<?= $data['foto'] ?? 'default_siswa.jpg' ?>">
            
            <div class="card-body">
                <div class="form-group">
                    <label>NIS</label>
                    <input type="number" name="nis" class="form-control" value="<?= $data['nis'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_lengkap'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <select name="id_kelas" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php while($k = mysqli_fetch_assoc($kelas)): ?>
                            <option value="<?= $k['id'] ?>" <?= ($data && $data['id_kelas'] == $k['id']) ? 'selected' : '' ?>>
                                <?= $k['nama_kelas'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Foto Siswa</label>
                    <input type="file" name="foto" class="form-control-file">
                    <small class="text-muted">*Kosongkan jika tidak ingin mengganti foto</small>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="<?= $id ? 'update' : 'simpan' ?>" class="btn btn-info">Simpan Data</button>
            </div>
        </form>
    </div>
</section>