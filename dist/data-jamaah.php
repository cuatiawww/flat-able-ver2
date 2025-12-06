<?php
// Set page specific variables
$page_title = 'Data Jamaah';
$active_menu = 'data-jamaah';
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
              <div class="col-sm-auto"><div class="page-header-title"><h5 class="mb-0 mb-0 font-weight-600 fw-bold">DATA JAMAAH</h5>
                <P>Tatakelola data jamaah</P>
            </div>
        </div>
              <div class="col-sm-auto"><ul class="breadcrumb"><li class="breadcrumb-item"><a href="beranda.php"><i class="ph-duotone ph-house"></i></a></li><li class="breadcrumb-item">Hasil Pemeriksaan</li></ul></div>
              <div style="margin-top: -5px;">
                    <a class="btn btn-sm btn-light-primary rounded-pill px-2" role="button" target="_blank" href="https://getbootstrap.com/docs/5.2/components/buttons/">
                      <i class="ti ti-external-link me-1"></i>
                      Reference
                    </a>
                  </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <!-- Matrix View -->
            <div id="matrix-view" class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h5>DAFTAR JAMAAH & KLOTER</h5>
                  <p>Daftar data jemaah dan kloter/embarkasi yang sudah tercatat.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <button id="btn-add-hasil" class="btn btn-primary">TAMBAH</button>
                </div>
              </div>
              <div class="card-body table-border-style">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Tanggal Pemeriksaan</th>
                          <th>Nama Lengkap</th>
                          <th>Nomor Porsi</th>
                          <th>Nomor Paspor</th>
                          <th>Jenis Kelamin</th>
                          <th>Umur</th>
                          <th>Total Pemeriksaan</th>
                          <th>keluhan terakhir</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody id="hasil-table-body">
                        <tr>
                          <td>1</td>
                          <td>2024-12-01</td>
                          <td>Ahmad Rifki</td>
                          <td>P001</td>
                          <td>A12345678</td>
                          <td>L</td>
                          <td>39</td>
                          <td>3</td>
                          <td>Tidak ada keluhan</td>
                          <td><button class="btn btn-primary d-inline-flex">Pemeriksaan</button></td>
                        </tr>
                        <tr>
                          <td>2</td>
                          <td>2024-12-02</td>
                          <td>Siti Nurhaliza</td>
                          <td>P002</td>
                          <td>B87654321</td>
                          <td>P</td>
                          <td>34</td>
                          <td>2</td>
                          <td>Sakit kepala ringan</td>
                          <td><button class="btn btn-primary d-inline-flex">Pemeriksaan</button></td>
                        </tr>
                        <tr>
                          <td>3</td>
                          <td>2024-12-03</td>
                          <td>Budi Santoso</td>
                          <td>P003</td>
                          <td>C11223344</td>
                          <td>L</td>
                          <td>36</td>
                          <td>4</td>
                          <td>Tekanan darah tinggi</td>
                          <td><button class="btn btn-primary d-inline-flex">Pemeriksaan</button></td>
                        </tr>
                        <tr>
                          <td>4</td>
                          <td>2024-12-04</td>
                          <td>Rina Wijaya</td>
                          <td>P004</td>
                          <td>D55667788</td>
                          <td>P</td>
                          <td>32</td>
                          <td>1</td>
                          <td>Tidak ada</td>
                          <td><button class="btn btn-primary d-inline-flex">Pemeriksaan</button></td>
                        </tr>
                        <tr>
                          <td>5</td>
                          <td>2024-12-05</td>
                          <td>Hendra Gunawan</td>
                          <td>P005</td>
                          <td>E99887766</td>
                          <td>L</td>
                          <td>37</td>
                          <td>5</td>
                          <td>Nyeri punggung</td>
                          <td><button class="btn btn-primary d-inline-flex">Pemeriksaan</button></td>
                        </tr>
                      </tbody>
                    </table>
                </div>
              </div>
            </div>

            <!-- Form View -->
            <div id="form-view" class="card" style="display:none;">
              <div class="card-header">
                <h5>Form Master Data Jemaah & Kloter/Embarkasi</h5>
              </div>
              <div class="card-body">
                <form id="hasil-form">
                  <div class="accordion" id="accordionForm">
                    <!-- A. MASTER DATA JAMAAH -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseA" aria-expanded="true">
                          <i class="ph-duotone ph-user me-2"></i> <strong>MASTER DATA JAMAAH – IDENTITAS DASAR</strong>
                        </button>
                      </h2>
                      <div id="collapseA" class="accordion-collapse collapse show" data-bs-parent="#accordionForm">
                        <div class="accordion-body">
                          <div class="row g-3">
                            <div class="col-md-4">
                              <label for="id_jemaah" class="form-label">ID Jemaah <span class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="id_jemaah" required>
                            </div>
                            <div class="col-md-4">
                              <label for="nomor_porsi" class="form-label">Nomor Porsi <span class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="nomor_porsi" required>
                            </div>
                            <div class="col-md-4">
                              <label for="nomor_paspor" class="form-label">Nomor Paspor <span class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="nomor_paspor" required>
                            </div>

                            <div class="col-md-4">
                              <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="nama_lengkap" required>
                            </div>
                            <div class="col-md-4">
                              <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                              <div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l" value="L" required>
                                  <label class="form-check-label" for="jk_l">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_p" value="P">
                                  <label class="form-check-label" for="jk_p">Perempuan</label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <label for="golongan_darah" class="form-label">Golongan Darah</label>
                              <input type="text" class="form-control" id="golongan_darah">
                            </div>

                            <div class="col-md-4">
                              <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="tempat_lahir" required>
                            </div>
                            <div class="col-md-4">
                              <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                              <input type="date" class="form-control" id="tanggal_lahir" required>
                            </div>
                            <div class="col-md-4">
                              <label for="umur" class="form-label">Umur</label>
                              <input type="number" class="form-control" id="umur" min="0">
                            </div>

                            <div class="col-md-4">
                              <label for="tanggal_pemeriksaan" class="form-label">Tanggal Pemeriksaan</label>
                              <input type="date" class="form-control" id="tanggal_pemeriksaan">
                            </div>
                            <div class="col-md-4">
                              <label for="total_pemeriksaan" class="form-label">Total Pemeriksaan</label>
                              <input type="number" class="form-control" id="total_pemeriksaan" min="0">
                            </div>
                            <div class="col-md-4">
                              <label for="keluhan_terakhir" class="form-label">Keluhan Terakhir</label>
                              <textarea class="form-control" id="keluhan_terakhir" rows="2"></textarea>
                            </div>

                            <div class="col-md-4">
                              <label class="form-label">Status Perkawinan</label>
                              <div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="status_perkawinan" id="sp_menikah" value="Menikah">
                                  <label class="form-check-label" for="sp_menikah">Menikah</label>
                                </div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="status_perkawinan" id="sp_belum" value="Belum Menikah">
                                  <label class="form-check-label" for="sp_belum">Belum Menikah</label>
                                </div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="status_perkawinan" id="sp_cerai" value="Cerai">
                                  <label class="form-check-label" for="sp_cerai">Cerai</label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                              <textarea class="form-control" id="alamat_lengkap" rows="2"></textarea>
                            </div>
                            <div class="col-md-4">
                              <label for="provinsi_id" class="form-label">Provinsi</label>
                              <input type="text" class="form-control" id="provinsi_id">
                            </div>

                            <div class="col-md-4">
                              <label for="kabupaten_id" class="form-label">Kabupaten</label>
                              <input type="text" class="form-control" id="kabupaten_id">
                            </div>
                            <div class="col-md-4">
                              <label for="kecamatan_kelurahan" class="form-label">Kecamatan/Kelurahan</label>
                              <input type="text" class="form-control" id="kecamatan_kelurahan">
                            </div>
                            <div class="col-md-4">
                              <label for="nomor_hp" class="form-label">Nomor HP/Kontak Darurat</label>
                              <input type="text" class="form-control" id="nomor_hp">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- B. INFORMASI KLOTER & EMBARKASI -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseB" aria-expanded="false">
                          <i class="ph-duotone ph-file-text me-2"></i><strong>INFORMASI KLOTER & EMBARKASI</strong>
                        </button>
                      </h2>
                      <div id="collapseB" class="accordion-collapse collapse" data-bs-parent="#accordionForm">
                        <div class="accordion-body">
                          <div class="row g-3">
                            <div class="col-md-4">
                              <label for="kode_kloter" class="form-label">Kode Kloter</label>
                              <input type="text" class="form-control" id="kode_kloter">
                            </div>
                            <div class="col-md-4">
                              <label for="nomor_kloter" class="form-label">Nomor Kloter</label>
                              <input type="text" class="form-control" id="nomor_kloter">
                            </div>
                            <div class="col-md-4">
                              <label for="embarkasi_id" class="form-label">Kode Embarkasi</label>
                              <input type="text" class="form-control" id="embarkasi_id">
                            </div>

                            <div class="col-md-4">
                              <label for="embarkasi_asal" class="form-label">Embarkasi Asal</label>
                              <input type="text" class="form-control" id="embarkasi_asal">
                            </div>
                            <div class="col-md-4">
                              <label class="form-label">Embarkasi Tujuan</label>
                              <div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="embarkasi_tujuan" id="et_jeddah" value="Jeddah">
                                  <label class="form-check-label" for="et_jeddah">Jeddah</label>
                                </div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="embarkasi_tujuan" id="et_madinah" value="Madinah">
                                  <label class="form-check-label" for="et_madinah">Madinah</label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <label class="form-label">Gelombang Keberangkatan</label>
                              <div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="gelombang_keberangkatan" id="gk_i" value="I">
                                  <label class="form-check-label" for="gk_i">I</label>
                                </div>
                                <div class="form-check form-check-inline">
                                  <input class="form-check-input" type="radio" name="gelombang_keberangkatan" id="gk_ii" value="II">
                                  <label class="form-check-label" for="gk_ii">II</label>
                                </div>
                              </div>
                            </div>

                            <div class="col-md-4">
                              <label for="tanggal_keberangkatan" class="form-label">Tanggal Keberangkatan</label>
                              <input type="date" class="form-control" id="tanggal_keberangkatan">
                            </div>
                            <div class="col-md-4">
                              <label for="tanggal_pemulangan" class="form-label">Tanggal Pemulangan</label>
                              <input type="date" class="form-control" id="tanggal_pemulangan">
                            </div>
                            <div class="col-md-4">
                              <label for="hotel_madinah" class="form-label">Hotel Madinah</label>
                              <input type="text" class="form-control" id="hotel_madinah">
                            </div>

                            <div class="col-md-4">
                              <label for="hotel_makkah" class="form-label">Hotel Makkah</label>
                              <input type="text" class="form-control" id="hotel_makkah">
                            </div>
                            <div class="col-md-8">
                              <label for="sektor_daker_maktab" class="form-label">Sektor / Daker / Maktab</label>
              <input type="text" class="form-control" id="sektor_daker_maktab">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row mt-4">
                    <div class="col-12 d-flex justify-content-end gap-2">
                      <button type="button" id="btn-kembali" class="btn btn-outline-secondary">Kembali</button>
                      <button type="submit" class="btn btn-primary">Simpan Data Jemaah</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="../assets/js/pages/data-jamaah.js"></script>

<?php include 'includes/footer.php'; ?>
