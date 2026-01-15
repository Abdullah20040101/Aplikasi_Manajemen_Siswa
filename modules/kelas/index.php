<?php
$query = "SELECT k.*, g.nama_lengkap AS wali_kelas FROM kelas k LEFT JOIN guru g ON k.wali_kelas_id = g.id";
$result = mysqli_query($koneksi, $query);
?>
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Manajemen Kelas</h1>
  </div>
</div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="main.php?page=tambah-kelas" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kelas</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Kapasitas</th>
                        <th>Wali Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_kelas'] ?></td>
                        <td><?= $row['kapasitas'] ?></td>
                        <td><?= $row['wali_kelas'] ?? '-' ?></td>
                        <td>
                            <a href="main.php?page=edit-kelas&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="modules/kelas/proses.php?aksi=hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kelas ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>