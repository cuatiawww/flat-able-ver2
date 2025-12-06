 <!-- [ Sidebar Menu ] start -->

<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="beranda.php" class="b-brand text-primary">
        <!-- ========   Change your logo from here   ============ -->
        <img src="../assets/images/logo-kemenkes.svg" alt="logo image" class="logo-lg" />
      </a>
    </div>
    <div class="card pc-user-card">
      <div class="card-body">
        <div class="nav-user-image">
          <a data-bs-toggle="collapse" href="#navuserlink">
            <img src="../assets/images/user/profil.png" alt="user-image" class="user-avtar rounded-circle" />
          </a>
        </div>
        <div class="pc-user-collpsed collapse" id="navuserlink">
          <h4 class="mb-0"><?php echo isset($user_name) ? $user_name : 'FACHRI DJURI'; ?></h4>
          <span><?php echo isset($user_role) ? $user_role : 'AKUN TKHI'; ?></span>
          <ul>
            <li
              ><a class="pc-user-links">
                <i class="ph-duotone ph-user"></i>
                <span>AKUN PETUGAS</span>
              </a></li
            >
            <li
              ><a class="pc-user-links">
                <i class="ph-duotone ph-gear"></i>
                <span>PENGATURAN</span>
              </a></li
            >
            <li
              ><a class="pc-user-links">
                <i class="ph-duotone ph-lock-key"></i>
                <span>UBAH PASSWORD</span>
              </a></li
            >
            <li
              ><a class="pc-user-links">
                <i class="ph-duotone ph-power"></i>
                <span>Logout</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">
        <li class="pc-item pc-caption">
          <label style="color: #000000">DASHBOARD & LAPORAN</label>
          <span>Laporan Kinerja Sistem Pencatatan dan Pelaporan </span>
          <ul class="pc-submenu"></ul>
        </li>
        <li class="pc-item <?php echo (isset($active_menu) && $active_menu == 'beranda') ? 'active' : ''; ?>">
          <a href="beranda.php" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-house"></i>
            </span>
            <span class="pc-mtext">BERANDA</span>
          </a>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-truck"></i>
            </span>
            <span class="pc-mtext">DASHBOARD</span>
          </a>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-test-tube"></i>
            </span>
            <span class="pc-mtext">LAPORAN</span>
          </a>
        </li>
      </ul>

      <ul class="pc-navbar">
        <li class="pc-item pc-caption">
          <label style="color: #000000">MASTER DATA & KONFIGURASI </label>
          <span>Data Referensi dan Konfigurasi Sistem</span>
          <ul class="pc-submenu"></ul>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-house"></i>
            </span>
            <span class="pc-mtext">DATA DUKUNG</span>
          </a>
        </li>
        <li class="pc-item <?php echo (isset($active_menu) && $active_menu == 'data-jamaah') ? 'active' : ''; ?>">
          <a href="data-jamaah.php" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-truck"></i>
            </span>
            <span class="pc-mtext">DATA JAMAAH</span>
          </a>
        </li>
      </ul>

      <ul class="pc-navbar">
        <li class="pc-item pc-caption">
          <label style="color: #000000">PENCATATAN & PELAPORAN </label>
          <span>Transaksi & Tatakelola Sistem</span>
          <ul class="pc-submenu"></ul>
        </li>
        <li class="pc-item <?php echo (isset($active_menu) && $active_menu == 'pemeriksaan') ? 'active' : ''; ?>">
          <a href="pemeriksaan.php" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-house"></i>
            </span>
            <span class="pc-mtext">PEMERIKSAAN</span>
          </a>
        </li>
        <li class="pc-item <?php echo (isset($active_menu) && $active_menu == 'visitasi') ? 'active' : ''; ?>">
          <a href="visitasi.php" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-truck"></i>
            </span>
            <span class="pc-mtext">VISITASI</span>
          </a>
        </li>
        <li class="pc-item <?php echo (isset($active_menu) && $active_menu == 'pengawasan-makanan') ? 'active' : ''; ?>">
          <a href="pengawasan-makanan.php" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-test-tube"></i>
            </span>
            <span class="pc-mtext">PENGAWASAN MAKANAN</span>
          </a>
        </li>
      </ul>

            <ul class="pc-navbar">
        <li class="pc-item pc-caption">
          <label style="color: #000000">BANTUAN</label>
          <span>Petunjuk Teknis dan Layanan Bantuan</span>
          <ul class="pc-submenu"></ul>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-house"></i>
            </span>
            <span class="pc-mtext">TUTORIAL</span>
          </a>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-truck"></i>
            </span>
            <span class="pc-mtext">KONTAK</span>
          </a>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-test-tube"></i>
            </span>
            <span class="pc-mtext">DOWNLOAD</span>
          </a>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon">
              <i class="ph-duotone ph-test-tube"></i>
            </span>
            <span class="pc-mtext">VERSI SISTEM</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- [ Sidebar Menu ] end -->
