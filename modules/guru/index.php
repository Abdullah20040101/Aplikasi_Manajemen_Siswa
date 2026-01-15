<?php
$query = "SELECT * FROM guru ORDER BY nama_lengkap ASC";
$result = mysqli_query($koneksi, $query);
?>
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Data Guru & Staff</h1>
  </div>
</div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="main.php?page=tambah-guru" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Guru</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="<?= ($row['foto'] == 'default_guru.jpg') ? 'https://ui-avatars.com/api/?name='.$row['nama_lengkap'] : 'uploads/guru/'.$row['foto'] ?>" width="40" class="img-circle">
                        </td>
                        <td><?= $row['nip'] ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><span class="badge badge-info"><?= $row['role'] ?></span></td>
                        <td><?= $row['status_aktif'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Non-Aktif</span>' ?></td>
                        <td>
                            <a href="main.php?page=edit-guru&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="modules/guru/proses.php?aksi=hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus guru ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>