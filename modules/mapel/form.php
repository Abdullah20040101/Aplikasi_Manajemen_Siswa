<?php
$id = $_GET['id'] ?? '';
$data = null;
if($id) {
    $q = mysqli_query($koneksi, "SELECT * FROM mapel WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
}
?>
<div class="content-header"><h1 class="m-0"><?= $id ? 'Edit' : 'Tambah' ?> Mata Pelajaran</h1></div>
<section class="content">
    <div class="card card-primary">
        <form action="modules/mapel/proses.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">
            <div class="card-body">
                <div class="form-group">
                    <label>Kode Mapel</label>
                    <input type="text" name="kode" class="form-control" value="<?= $data['kode_mapel'] ?? '' ?>" required placeholder="Contoh: MTK-X">
                </div>
                <div class="form-group">
                    <label>Nama Mata Pelajaran</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_mapel'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="Wajib" <?= ($data && $data['kategori']=='Wajib') ? 'selected' : '' ?>>Wajib</option>
                        <option value="Peminatan" <?= ($data && $data['kategori']=='Peminatan') ? 'selected' : '' ?>>Peminatan</option>
                        <option value="Mulok" <?= ($data && $data['kategori']=='Mulok') ? 'selected' : '' ?>>Muatan Lokal</option>
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="<?= $id ? 'update' : 'simpan' ?>" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</section>