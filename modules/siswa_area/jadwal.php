<?php
$id_siswa = $_SESSION['user_id'];

// 1. Cari tahu siswa ini kelas berapa?
$cek_kelas = mysqli_query($koneksi, "SELECT id_kelas FROM siswa WHERE id='$id_siswa'");
$dt_siswa  = mysqli_fetch_assoc($cek_kelas);
$id_kelas  = $dt_siswa['id_kelas'];

// 2. Ambil jadwal dengan JOIN ke tabel jam_pelajaran
// Perhatikan baris JOIN jam_pelajaran di bawah ini
$query = "SELECT j.*, 
                 m.nama_mapel, 
                 g.nama_lengkap as nama_guru,
                 jp.jam_mulai, 
                 jp.jam_selesai
          FROM jadwal j
          JOIN mapel m ON j.id_mapel = m.id
          JOIN guru g ON j.id_guru = g.id
          JOIN jam_pelajaran jp ON j.id_jam = jp.id
          WHERE j.id_kelas = '$id_kelas'
          ORDER BY FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jp.jam_mulai ASC";

$jadwal = mysqli_query($koneksi, $query);

if (!$jadwal) {
    die("Error Query: " . mysqli_error($koneksi));
}
?>

<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0"><i class="fas fa-calendar-alt"></i> Jadwal Pelajaran Saya</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="card card-primary card-outline">
        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead class="bg-primary">
                    <tr>
                        <th>Hari</th>
                        <th>Jam & Ruang</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($jadwal) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($jadwal)): ?>
                        <tr>
                            <td class="font-weight-bold"><?= $row['hari'] ?></td>
                            <td>
                                <span class="badge badge-info" style="font-size:13px">
                                    <?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?>
                                </span>
                                <br>
                                <small class="text-muted"><i class="fas fa-door-open"></i> <?= $row['ruangan'] ?></small>
                            </td>
                            <td style="vertical-align: middle; font-weight:bold;"><?= $row['nama_mapel'] ?></td>
                            <td style="vertical-align: middle;"><?= $row['nama_guru'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center p-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i><br>
                                <h5>Belum ada jadwal untuk kelas kamu.</h5>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</section>