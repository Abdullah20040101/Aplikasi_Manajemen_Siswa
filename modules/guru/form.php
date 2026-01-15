<?php
$id = $_GET['id'] ?? '';
$data = null;
if($id) {
    $q = mysqli_query($koneksi, "SELECT * FROM guru WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
}
?>
<div class="content-header"><h1 class="m-0"><?= $id ? 'Edit' : 'Tambah' ?> Guru</h1></div>
<section class="content">
    <div class="card card-primary">
        <form action="modules/guru/proses.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id'] ?? '' ?>">
            <div class="card-body">
                <div class="form-group">
                    <label>NIP</label>
                    <input type="number" name="nip" class="form-control" value="<?= $data['nip'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap (Gelar)</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_lengkap'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Password Login</label>
                    <input type="password" name="password" class="form-control" placeholder="<?= $id ? 'Kosongkan jika tidak ubah password' : 'Wajib diisi' ?>" <?= $id ? '' : 'required' ?>>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="guru" <?= ($data && $data['role']=='guru') ? 'selected' : '' ?>>Guru Pengajar</option>
                                <option value="admin" <?= ($data && $data['role']=='admin') ? 'selected' : '' ?>>Administrator</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" <?= ($data && $data['status_aktif']=='1') ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= ($data && $data['status_aktif']=='0') ? 'selected' : '' ?>>Non-Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control-file">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" name="<?= $id ? 'update' : 'simpan' ?>" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</section>