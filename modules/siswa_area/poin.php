<?php
$id_siswa = $_SESSION['user_id'];

// Ambil riwayat poin siswa ini
$query = "SELECT r.*, p.nama_poin, p.jenis, p.skor
          FROM riwayat_poin r
          JOIN poin_kategori p ON r.id_poin = p.id
          WHERE r.id_siswa = '$id_siswa'
          ORDER BY r.tanggal DESC";
$data = mysqli_query($koneksi, $query);
?>

<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0"><i class="fas fa-star"></i> Catatan Poin Saya</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="card card-warning card-outline">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kejadian</th>
                        <th>Jenis</th>
                        <th>Skor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no=1; 
                    if(mysqli_num_rows($data) > 0):
                        while($row = mysqli_fetch_assoc($data)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= $row['nama_poin'] ?></td>
                        <td>
                            <?php if($row['jenis'] == 'Prestasi'): ?>
                                <span class="badge badge-success">Prestasi</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Pelanggaran</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <b class="<?= $row['skor'] < 0 ? 'text-danger' : 'text-success' ?>">
                                <?= $row['skor'] > 0 ? '+'.$row['skor'] : $row['skor'] ?>
                            </b>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            <i>Tidak ada catatan poin.</i>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>