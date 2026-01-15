<?php
$query = "SELECT * FROM jam_pelajaran ORDER BY jam_mulai ASC";
$result = mysqli_query($koneksi, $query);
?>
<div class="content-header"><h1 class="m-0">Pengaturan Jam Pelajaran</h1></div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="main.php?page=tambah-jam" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Sesi</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Sesi</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['nama_sesi'] ?></td>
                        <td><?= date('H:i', strtotime($row['jam_mulai'])) ?></td>
                        <td><?= date('H:i', strtotime($row['jam_selesai'])) ?></td>
                        <td>
                            <a href="modules/jam/proses.php?aksi=hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus sesi ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>