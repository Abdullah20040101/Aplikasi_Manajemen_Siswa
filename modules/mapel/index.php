<?php
$result = mysqli_query($koneksi, "SELECT * FROM mapel ORDER BY nama_mapel ASC");
?>
<div class="content-header"><h1 class="m-0">Mata Pelajaran</h1></div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="main.php?page=tambah-mapel" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Mapel</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Mapel</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['kode_mapel'] ?></td>
                        <td><?= $row['nama_mapel'] ?></td>
                        <td><?= $row['kategori'] ?></td>
                        <td>
                            <a href="main.php?page=edit-mapel&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="modules/mapel/proses.php?aksi=hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>