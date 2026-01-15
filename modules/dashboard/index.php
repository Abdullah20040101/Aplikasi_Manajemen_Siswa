<?php
$role = $_SESSION['role'];
$id_user = $_SESSION['user_id'];

// =================================================================================
// TAMPILAN 1: KHUSUS SISWA (Lihat Profil & Poin Sendiri)
// =================================================================================
if($role == 'siswa') {
    // Ambil data detail siswa
    $q_siswa = mysqli_query($koneksi, "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas=k.id WHERE s.id='$id_user'");
    $me = mysqli_fetch_assoc($q_siswa);
    
    // Ambil Total Poin Siswa Ini
    $q_poin = mysqli_query($koneksi, "SELECT 
                SUM(CASE WHEN pk.jenis='Prestasi' THEN pk.skor ELSE 0 END) as prestasi,
                SUM(CASE WHEN pk.jenis='Pelanggaran' THEN pk.skor ELSE 0 END) as pelanggaran
              FROM riwayat_poin rp 
              JOIN poin_kategori pk ON rp.id_poin=pk.id 
              WHERE rp.id_siswa='$id_user'");
    $poin = mysqli_fetch_assoc($q_poin);
    
    // Hitung sisa poin (Misal poin awal 100)
    $total_poin = 100 + ($poin['prestasi'] ?? 0) + ($poin['pelanggaran'] ?? 0); 
?>
    <div class="content-header"><h1 class="m-0">Halo, <?= $me['nama_lengkap'] ?>!</h1></div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" src="https://ui-avatars.com/api/?name=<?= $me['nama_lengkap'] ?>&background=random" alt="User profile picture">
                            </div>
                            <h3 class="profile-username text-center"><?= $me['nama_lengkap'] ?></h3>
                            <p class="text-muted text-center"><?= $me['nama_kelas'] ?> | NIS: <?= $me['nis'] ?></p>
                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b>Sisa Poin</b> <a class="float-right badge badge-success" style="font-size:14px"><?= $total_poin ?></a>
                                </li>
                                <li class="list-group-item">
                                    <b>Pelanggaran</b> <a class="float-right text-danger"><?= $poin['pelanggaran'] ?? 0 ?></a>
                                </li>
                                <li class="list-group-item">
                                    <b>Prestasi</b> <a class="float-right text-success">+<?= $poin['prestasi'] ?? 0 ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="callout callout-info">
                        <h5><i class="fas fa-bullhorn"></i> Selamat Datang!</h5>
                        <p>Ini adalah halaman dashboard khusus siswa. Gunakan menu di samping untuk melihat jadwal pelajaran dan riwayat poin kamu secara lengkap.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php 
// =================================================================================
// TAMPILAN 2: KHUSUS ADMIN & GURU (Lihat Statistik & Grafik)
// =================================================================================
} else { 

    // 1. Query Statistik Angka
    $jml_siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa"));
    $jml_guru  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM guru"));
    $jml_kelas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kelas"));

    $hari_ini = date('Y-m-d');
    $jml_poin  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM riwayat_poin WHERE tanggal = '$hari_ini'"));

    // 2. Query Data untuk Chart (Top 5 Poin)
    $query_chart = mysqli_query($koneksi, "
        SELECT pk.nama_poin, COUNT(rp.id) as jumlah 
        FROM riwayat_poin rp 
        JOIN poin_kategori pk ON rp.id_poin = pk.id 
        GROUP BY pk.nama_poin 
        ORDER BY jumlah DESC 
        LIMIT 5
    ");

    $labels = [];
    $data_chart = [];
    while($row = mysqli_fetch_assoc($query_chart)) {
        $labels[] = $row['nama_poin'];
        $data_chart[] = $row['jumlah'];
    }
?>
    <div class="content-header">
      <div class="container-fluid">
        <h1 class="m-0">Dashboard Statistik</h1>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner"><h3><?= $jml_siswa ?></h3><p>Total Siswa</p></div>
              <div class="icon"><i class="fas fa-user-graduate"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner"><h3><?= $jml_guru ?></h3><p>Total Guru</p></div>
              <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner"><h3><?= $jml_kelas ?></h3><p>Total Kelas</p></div>
              <div class="icon"><i class="fas fa-school"></i></div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner"><h3><?= $jml_poin ?></h3><p>Kasus Hari Ini</p></div>
              <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Statistik Pelanggaran/Prestasi Terbanyak</h3>
              </div>
              <div class="card-body">
                <canvas id="poinChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      var ctx = document.getElementById('poinChart').getContext('2d');
      var myChart = new Chart(ctx, {
          type: 'bar',
          data: {
              labels: <?= json_encode($labels) ?>,
              datasets: [{
                  label: 'Jumlah Kejadian',
                  data: <?= json_encode($data_chart) ?>,
                  backgroundColor: 'rgba(60, 141, 188, 0.9)',
                  borderColor: 'rgba(60, 141, 188, 0.8)',
                  borderWidth: 1
              }]
          },
          options: {
              indexAxis: 'x', // Grafik Batang Tegak
              scales: {
                  y: { beginAtZero: true }
              }
          }
      });
    </script>
<?php } ?>