<?php
// Set page specific variables
$page_title = 'Beranda';
$active_menu = 'beranda';
$user_name = 'FACHRI DJURI';
$user_role = 'AKUN TKHI';
$page_script = '../assets/js/pages/dashboard-analytics.js';

// Include header
include 'includes/header.php';
?>

<?php include 'includes/sidebar.php'; ?>

<?php include 'includes/navbar.php'; ?>

    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
          <div class="page-block">
            <div class="row align-items-center justify-content-between">
              <div class="col-sm-auto">
                <div class="page-header-title">
                  <h5 class="mb-0 font-weight-600 fw-bold">BERANDA</h5>
                </div>

                <P>Tatakelola Pencatatan dan Pelaporan Jamaah Haji di Arab Saudi</P>
              </div>
              <div class="col-sm-auto">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item"
                    ><a href="beranda.php"><i class="ph-duotone ph-house"></i></a
                  ></li>
                  <li class="breadcrumb-item" aria-current="page">BERANDA SISKOHATKES</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">

        <!-- === HEADER WELCOME SECTION === -->
        <h5>SELAMAT DATANG <?php echo strtoupper($user_name); ?></h5>
        <p>
          Anda dapat melihat kinerja dan informasi terkait dengan status pencatatan dan pelaporan anda
          pada halaman beranda ini.
        </p>

        <hr class="my-3">

        <!-- === CONTENT WRAPPED INSIDE SAME CARD === -->
        <div class="row">
          <div class="col-md-4 col-xxl-4">
            <div class="card statistics-card-1 shadow-sm">
              <div class="card-body">
                <img src="../assets/images/widget/img-status-2.svg" alt="img" class="img-fluid img-bg" />
                <div class="d-flex align-items-center">
                  <div class="avtar bg-brand-color-1 text-white me-3">
                    <i class="ph-duotone ph-users f-26"></i>
                  </div>
                  <div>
                    <p class="text-muted mb-0">Total Jamaah Anda</p>
                    <div class="d-flex align-items-end">
                      <h2 class="mb-0 f-w-500">130</h2>
                      <span class="badge bg-light-success ms-2"><i class="ti ti-chevrons-up"></i> 10</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- OTHER 2 CARDS REMAIN SAME -->
          <div class="col-md-4 col-xxl-4">
            <div class="card statistics-card-1 shadow-sm">
              <div class="card-body">
                <img src="../assets/images/widget/img-status-1.svg" alt="img" class="img-fluid img-bg" />
                <div class="d-flex align-items-center">
                  <div class="avtar bg-brand-color-2 text-white me-3">
                    <i class="ph-duotone ph-stethoscope f-26"></i>
                  </div>
                  <div>
                    <p class="text-muted mb-0">Total Pemeriksaan</p>
                    <div class="d-flex align-items-end">
                      <h2 class="mb-0 f-w-500">20<small class="text-muted"></small></h2>
                      <span class="badge bg-light-danger ms-2">
                        <i class="ti ti-chevrons-down"></i> 5</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-xxl-4">
            <div class="card statistics-card-1 shadow-sm">
              <div class="card-body">
                <img src="../assets/images/widget/img-status-3.svg" alt="img" class="img-fluid img-bg" />
                <div class="d-flex align-items-center">
                  <div class="avtar bg-brand-color-3 text-white me-3">
                    <i class="ph-duotone ph-users-four f-26"></i>
                  </div>
                  <div>
                    <p class="text-muted mb-0" style="font-size: 12px;">Total Kasus Pengawasan makanan</p>
                    <div class="d-flex align-items-end">
                      <h2 class="mb-0 f-w-500">60</h2>
                      <span class="badge bg-light-success ms-2"><i class="ti ti-chevrons-up"></i> 7</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Row for Website Metrics, Visitor, and Traffic Source -->
        <div class="row mt-4">
          <div class="col-xxl-6 col-md-12">
            <div class="card">
              <div class="card-header">
                <h5>Tren Pemeriksaan Jamaah</h5>
              </div>
              <div class="card-body pl-0 pb-0">
                <div class="row text-center">
                  <div class="col">
                    <h6>8</h6>
                    <span>Rawat Jalan</span>
                  </div>
                  <div class="col">
                    <h6>25</h6>
                    <span>Rujuk</span>
                  </div>
                  <div class="col">
                    <h6>5</h6>
                    <span>Emergency Respond</span>
                  </div>
                  <div class="col">
                    <h6>10</h6>
                    <span>Visitasi JH</span>
                  </div>
                </div>
                <div id="revenue-chart"></div>
              </div>
            </div>
          </div>
          <div class="col-xxl-6 col-md-16">
            <div class="row">
              <div class="col-xxl-6 col-md-6">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-auto">
                        <span>Tren Pemeriksaan Makanan</span>
                      </div>
                      <div class="col text-end">
                        <h2 class="mb-0">102</h2>
                      </div>
                    </div>
                    <div id="customer-chart"></div>
                    <div class="row mt-3 text-center">
                      <div class="col text-center">
                        <h3 class="m-0">90</h3>
                        <span class="d-block" style="font-size: 13px;"> Memenuhi Syarat</span>
                      </div>
                      <div class="col text-center">
                        <h3 class="m-0">12</h3>
                        <span class="d-block" style="font-size: 13px;">Tidak Memenuhi Syarat</span>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-6 col-md-6">
                <div class="card bg-info text-white">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-auto">
                        <span>Visitasi Rujuk Meninggal</span>
                      </div>
                      <div class="col text-end">
                        <h2 class="mb-0 text-white">85</h2>
                      </div>
                    </div>
                    <div id="customer-chart1"></div>
                    <div class="row mt-3 text-center">
                      <div class="col">
                        <h3 class="m-0 text-white">70</h3>
                        <span>Rujuk</span>
                      </div>
                      <div class="col">
                        <h3 class="m-0 text-white">15</h3>
                        <span>Meninggal</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
        <!-- [ Main Content ] end -->
      </div>
    </div>
    <!-- [ Main Content ] end -->

<?php include 'includes/footer.php'; ?>
