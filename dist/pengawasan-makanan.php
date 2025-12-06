<?php
// Set page specific variables
$page_title = 'Pengawasan Makanan';
$active_menu = 'pengawasan-makanan';
$user_name = 'FACHRI DJURI';
$user_role = 'AKUN TKHI';
$page_script = '';

// Include header
include 'includes/header.php';
?>

<?php include 'includes/sidebar.php'; ?>

<?php include 'includes/navbar.php'; ?>

    <div class="pc-container">
      <div class="pc-content">
        <div class="page-header">
          <div class="page-block">
            <div class="row align-items-center justify-content-between">
              <div class="col-sm-auto">
                <div class="page-header-title">
                  <h5 class="mb-0 font-weight-600 fw-bold">PENGAWASAN MAKANAN</h5>
                </div>
                <P>Tatakelola Pengawasan Makanan Jamaah Haji</P>
              </div>
              <div class="col-sm-auto">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="beranda.php"><i class="ph-duotone ph-house"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page">PENGAWASAN MAKANAN</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content Area -->
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h5>Data Pengawasan Makanan</h5>
              </div>
              <div class="card-body">
                <p>Halaman untuk pencatatan dan pelaporan pengawasan makanan jamaah haji.</p>
                <!-- Content akan ditambahkan sesuai kebutuhan -->
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

<?php include 'includes/footer.php'; ?>
