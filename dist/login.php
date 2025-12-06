<?php
// Set page specific variables
$page_title = 'Login';

// Include header
include 'includes/header-auth.php';
?>

    <div class="auth-main v1" style="background-image: url('../assets/images/background-siskohatkes.webp'); background-size: cover; background-position: center;">
      <div class="bg-overlay bg-white" style="opacity: 0.3;"></div>
      <div class="auth-wrapper">
        <div class="auth-form">
          <a href="#" class="d-block mt-5"><img src="../assets/images/logo-kemenkes.svg" alt="img" /></a>
          <div class="card mb-5 mt-3">
            <div class="card-header" style="background-color: #2AB2A8;">
              <h4 class="text-center text-white f-w-500 mb-0">Sistem Komputerisasi Haji Terpadu Bidang Kesehatan <br>SISKOHATKES ARAB SAUDI</h4>
            </div>
            <div class="card-body">
              <form action="beranda.php" method="POST">
                <div class="mb-3">
                  <input type="email" class="form-control" id="floatingInput" name="email" placeholder="Email" required />
                </div>
                <div class="mb-3">
                  <input type="password" class="form-control" id="floatingInput1" name="password" placeholder="Password" required />
                </div>
                <div class="d-flex mt-1 justify-content-between align-items-center">
                  <div class="form-check">
                    <input class="form-check-input input-primary" type="checkbox" id="customCheckc1" name="remember" checked />
                    <label class="form-check-label text-muted" for="customCheckc1">Remember me?</label>
                  </div>
                </div>
                <div class="d-grid mt-4">
                  <button type="submit" class="btn btn-primary">Login</button>
                </div>
              </form>
            </div>
            <div class="card-footer border-top">
              <div class="d-flex justify-content-between align-items-end">
                <div>
                  <h6 class="f-w-500 mb-0 link-primary">Bantuan</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- [ Main Content ] end -->

<?php include 'includes/footer-auth.php'; ?>
