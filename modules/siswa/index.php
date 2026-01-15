<?php
// Filter Pencarian
$where = " WHERE 1=1 ";
if(isset($_POST['cari'])){
    $key = $_POST['keyword'];
    $where .= " AND (nama_lengkap LIKE '%$key%' OR nis LIKE '%$key%')";
}

$query = "SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id $where ORDER BY s.id DESC";
$result = mysqli_query($koneksi, $query);
?>
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Data Siswa</h1>
  </div>
</div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="main.php?page=tambah-siswa" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
            <div class="card-tools">
                <form action="" method="post">
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input type="text" name="keyword" class="form-control float-right" placeholder="Cari Siswa...">
                        <div class="input-group-append">
                            <button type="submit" name="cari" class="btn btn-default"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <?php if($row['foto'] != 'default_siswa.jpg'): ?>
                                <img src="uploads/siswa/<?= $row['foto'] ?>" width="40" height="40" class="img-circle">
                            <?php else: ?>
                                <img src="https://ui-avatars.com/api/?name=<?= $row['nama_lengkap'] ?>" width="40" class="img-circle">
                            <?php endif; ?>
                        </td>
                        <td><?= $row['nis'] ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><span class="badge badge-success"><?= $row['nama_kelas'] ?? 'Belum ada' ?></span></td>
                        <td>
                            <a href="main.php?page=edit-siswa&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="modules/siswa/proses.php?aksi=hapus&id=<?= $row['id'] ?>&foto=<?= $row['foto'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus siswa ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>