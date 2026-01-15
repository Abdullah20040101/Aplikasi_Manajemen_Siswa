<?php
$page = $_GET['page'] ?? '';
$role = $_SESSION['role']; // Ambil role (admin/guru/siswa)
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="main.php?page=dashboard" class="brand-link">
      <span class="brand-text font-weight-light">Sistem Sekolah</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <?php 
            // Ambil nama foto dari session (pastikan sudah update cek_login.php)
            $foto_profil = $_SESSION['foto'] ?? ''; 
            
            // Tentukan folder berdasarkan role
            $folder = ($role == 'siswa') ? 'assets/img/siswa/' : 'assets/img/guru/';
            
            // Cek apakah ada file fotonya di folder?
            if($foto_profil != "" && file_exists($folder . $foto_profil)) {
                $link_gambar = $folder . $foto_profil;
            } else {
                // Jika tidak ada foto, pakai Inisial (UI Avatars)
                $link_gambar = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['nama']) . "&background=random&color=fff";
            }
          ?>
          <img src="<?= $link_gambar ?>" class="img-circle elevation-2" alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= $_SESSION['nama'] ?></a>
          <span class="badge badge-secondary"><?= strtoupper($role) ?></span>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <li class="nav-item">
            <a href="main.php?page=dashboard" class="nav-link <?= ($page == 'dashboard' || $page == '') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <?php if($role == 'admin'): ?>
          
          <li class="nav-header">ADMINISTRATOR</li>
          
          <?php $master_active = in_array($page, ['guru', 'siswa', 'kelas', 'mapel']); ?>
          <li class="nav-item <?= $master_active ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link <?= $master_active ? 'active' : '' ?>">
              <i class="nav-icon fas fa-database"></i>
              <p>Master Data <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="main.php?page=guru" class="nav-link <?= $page=='guru'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Data Guru</p></a></li>
              <li class="nav-item"><a href="main.php?page=siswa" class="nav-link <?= $page=='siswa'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Data Siswa</p></a></li>
              <li class="nav-item"><a href="main.php?page=kelas" class="nav-link <?= $page=='kelas'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Data Kelas</p></a></li>
              <li class="nav-item"><a href="main.php?page=mapel" class="nav-link <?= $page=='mapel'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Mapel</p></a></li>
            </ul>
          </li>
          <?php endif; ?>


          <?php if($role == 'admin' || $role == 'guru'): ?>
          
          <li class="nav-header">MANAJEMEN</li>

          <?php $akademik_active = in_array($page, ['jam', 'jadwal', 'absensi']); ?>
          <li class="nav-item <?= $akademik_active ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link <?= $akademik_active ? 'active' : '' ?>">
              <i class="nav-icon fas fa-graduation-cap"></i>
              <p>Akademik <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="main.php?page=jadwal" class="nav-link <?= $page=='jadwal'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Jadwal Pelajaran</p></a></li>
              <li class="nav-item"><a href="main.php?page=absensi" class="nav-link <?= $page=='absensi'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Input Absensi</p></a></li>
              <?php if($role == 'admin'): // Cuma admin yg bisa atur jam ?>
                <li class="nav-item"><a href="main.php?page=jam" class="nav-link <?= $page=='jam'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Pengaturan Jam</p></a></li>
              <?php endif; ?>
            </ul>
          </li>

          <?php $poin_active = in_array($page, ['poin-kategori', 'poin-input', 'poin-riwayat']); ?>
          <li class="nav-item <?= $poin_active ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link <?= $poin_active ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user-tag"></i>
              <p>Kesiswaan (Poin) <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <?php if($role == 'admin'): ?>
              <li class="nav-item"><a href="main.php?page=poin-kategori" class="nav-link <?= $page=='poin-kategori'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Kategori Poin</p></a></li>
              <?php endif; ?>
              <li class="nav-item"><a href="main.php?page=poin-input" class="nav-link <?= $page=='poin-input'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Input Pelanggaran</p></a></li>
              <li class="nav-item"><a href="main.php?page=poin-riwayat" class="nav-link <?= $page=='poin-riwayat'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Riwayat Poin</p></a></li>
            </ul>
          </li>

          <?php $laporan_active = in_array($page, ['laporan-absensi', 'laporan-poin']); ?>
          <li class="nav-item <?= $laporan_active ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link <?= $laporan_active ? 'active' : '' ?>">
              <i class="nav-icon fas fa-file-alt"></i>
              <p>Laporan <i class="right fas fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item"><a href="main.php?page=laporan-absensi" class="nav-link <?= $page=='laporan-absensi'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Laporan Absensi</p></a></li>
              <li class="nav-item"><a href="main.php?page=laporan-poin" class="nav-link <?= $page=='laporan-poin'?'active':'' ?>"><i class="far fa-circle nav-icon"></i><p>Laporan Poin</p></a></li>
            </ul>
          </li>
          <?php endif; ?>


          <?php if($role == 'siswa'): ?>
          <li class="nav-header">AREA SISWA</li>
          <li class="nav-item">
            <a href="main.php?page=siswa-jadwal" class="nav-link <?= $page=='siswa-jadwal'?'active':'' ?>">
              <i class="nav-icon fas fa-calendar"></i>
              <p>Jadwal Saya</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="main.php?page=siswa-poin" class="nav-link <?= $page=='siswa-poin'?'active':'' ?>">
              <i class="nav-icon fas fa-star"></i>
              <p>Catatan Poin Saya</p>
            </a>
          </li>
          <?php endif; ?>

          <li class="nav-header">AKUN</li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link text-danger">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>

        </ul>
      </nav>
    </div>
</aside>