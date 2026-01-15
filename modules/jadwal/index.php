<?php
// Ambil daftar kelas untuk filter
$kelas_result = mysqli_query($koneksi, "SELECT * FROM kelas");

// Logic Filter
$filter_kelas = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';
$where = "";
if($filter_kelas){
    $where = " WHERE j.id_kelas = '$filter_kelas' ";
}

// Query Kompleks (Join 5 Tabel)
$query = "SELECT j.*, k.nama_kelas, m.nama_mapel, g.nama_lengkap, jp.nama_sesi, jp.jam_mulai, jp.jam_selesai 
          FROM jadwal j
          JOIN kelas k ON j.id_kelas = k.id
          JOIN mapel m ON j.id_mapel = m.id
          JOIN guru g ON j.id_guru = g.id
          JOIN jam_pelajaran jp ON j.id_jam = jp.id
          $where
          ORDER BY FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jp.jam_mulai ASC";

$jadwal = mysqli_query($koneksi, $query);
?>

<div class="content-header"><h1 class="m-0">Jadwal Pelajaran</h1></div>
<section class="content">
  <div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="main.php?page=tambah-jadwal" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jadwal</a>
            
            <div class="card-tools">
                <form method="get" action="main.php" class="form-inline">
                    <input type="hidden" name="page" value="jadwal">
                    <select name="kelas_id" class="form-control mr-2" onchange="this.form.submit()">
                        <option value="">-- Tampilkan Semua Kelas --</option>
                        <?php foreach($kelas_result as $kls): ?>
                            <option value="<?= $kls['id'] ?>" <?= $filter_kelas == $kls['id'] ? 'selected' : '' ?>>
                                <?= $kls['nama_kelas'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Ruang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($jadwal)): ?>
                    <tr>
                        <td><b><?= $row['hari'] ?></b></td>
                        <td><?= date('H:i', strtotime($row['jam_mulai'])) ?> - <?= date('H:i', strtotime($row['jam_selesai'])) ?></td>
                        <td><span class="badge badge-info"><?= $row['nama_kelas'] ?></span></td>
                        <td><?= $row['nama_mapel'] ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><?= $row['ruangan'] ?></td>
                        <td>
                            <a href="modules/jadwal/proses.php?aksi=hapus&id=<?= $row['id'] ?>" class="text-danger" onclick="return confirm('Hapus jadwal ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>