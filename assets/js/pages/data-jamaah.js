document.addEventListener('DOMContentLoaded', function(){
  const matrixView = document.getElementById('matrix-view');
  const formView = document.getElementById('form-view');
  const btnAdd = document.getElementById('btn-add-hasil');
  const btnKembali = document.getElementById('btn-kembali');
  const tableBody = document.getElementById('hasil-table-body');
  const form = document.getElementById('hasil-form');

  let editingRowIndex = null;
  let formData = [];

  function loadData(){
    const stored = localStorage.getItem('jemaah_data');
    if(stored){
      try {
        formData = JSON.parse(stored);
        refreshTable();
      } catch(e) {
        console.error('Error loading data:', e);
        formData = [];
      }
    }
  }

  function saveData(){
    localStorage.setItem('jemaah_data', JSON.stringify(formData));
  }

  function showForm(){
    matrixView.style.display = 'none';
    formView.style.display = 'block';
    window.scrollTo({top:0, behavior:'smooth'});
  }

  function showMatrix(){
    formView.style.display = 'none';
    matrixView.style.display = 'block';
    window.scrollTo({top:0, behavior:'smooth'});
  }

  function escapeHtml(str){
    if(!str) return '';
    return String(str).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'","&#39;");
  }

  function refreshTable(){
    tableBody.innerHTML = '';
    formData.forEach((data, idx) => {
      const tr = document.createElement('tr');
      tr.innerHTML = '<td>' + (idx + 1) + '</td>' +
        '<td>' + escapeHtml(data.tanggal_pemeriksaan) + '</td>' +
        '<td>' + escapeHtml(data.nama_lengkap) + '</td>' +
        '<td>' + escapeHtml(data.nomor_porsi) + '</td>' +
        '<td>' + escapeHtml(data.nomor_paspor) + '</td>' +
        '<td>' + escapeHtml(data.jenis_kelamin) + '</td>' +
        '<td>' + escapeHtml(data.umur) + '</td>' +
        '<td>' + escapeHtml(data.total_pemeriksaan) + '</td>' +
        '<td>' + escapeHtml(data.keluhan_terakhir) + '</td>' +
        '<td><button class="btn btn-outline-primary d-inline-flex btn-edit" data-idx="' + idx + '">Edit</button> <button class="btn btn-outline-danger d-inline-flex btn-delete ms-1" data-idx="' + idx + '">Hapus</button></td>';
      tableBody.appendChild(tr);
    });
  }

  btnAdd.addEventListener('click', function(e){
    e.preventDefault();
    editingRowIndex = null;
    form.reset();
    showForm();
  });

  btnKembali.addEventListener('click', function(e){
    e.preventDefault();
    editingRowIndex = null;
    form.reset();
    showMatrix();
  });

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const getRadioValue = name => {
      const radios = document.getElementsByName(name);
      for (let r of radios) {
        if (r.checked) return r.value;
      }
      return '';
    };
    const data = {
      id_jemaah: document.getElementById('id_jemaah').value.trim(),
      nomor_porsi: document.getElementById('nomor_porsi').value.trim(),
      nomor_paspor: document.getElementById('nomor_paspor').value.trim(),
      nama_lengkap: document.getElementById('nama_lengkap').value.trim(),
      jenis_kelamin: getRadioValue('jenis_kelamin'),
      tempat_lahir: document.getElementById('tempat_lahir').value.trim(),
      tanggal_lahir: document.getElementById('tanggal_lahir').value,
      umur: document.getElementById('umur').value.trim(),
      tanggal_pemeriksaan: document.getElementById('tanggal_pemeriksaan').value,
      total_pemeriksaan: document.getElementById('total_pemeriksaan').value.trim(),
      keluhan_terakhir: document.getElementById('keluhan_terakhir').value.trim(),
      golongan_darah: document.getElementById('golongan_darah').value.trim(),
      status_perkawinan: getRadioValue('status_perkawinan'),
      alamat_lengkap: document.getElementById('alamat_lengkap').value.trim(),
      provinsi_id: document.getElementById('provinsi_id').value.trim(),
      kabupaten_id: document.getElementById('kabupaten_id').value.trim(),
      kecamatan_kelurahan: document.getElementById('kecamatan_kelurahan').value.trim(),
      nomor_hp: document.getElementById('nomor_hp').value.trim(),
      kode_kloter: document.getElementById('kode_kloter').value.trim(),
      nomor_kloter: document.getElementById('nomor_kloter').value.trim(),
      embarkasi_id: document.getElementById('embarkasi_id').value.trim(),
      embarkasi_asal: document.getElementById('embarkasi_asal').value.trim(),
      embarkasi_tujuan: getRadioValue('embarkasi_tujuan'),
      gelombang_keberangkatan: getRadioValue('gelombang_keberangkatan'),
      tanggal_keberangkatan: document.getElementById('tanggal_keberangkatan').value,
      tanggal_pemulangan: document.getElementById('tanggal_pemulangan').value,
      hotel_madinah: document.getElementById('hotel_madinah').value.trim(),
      hotel_makkah: document.getElementById('hotel_makkah').value.trim(),
      sektor_daker_maktab: document.getElementById('sektor_daker_maktab').value.trim()
    };

    if(!data.id_jemaah || !data.nomor_porsi || !data.nomor_paspor || !data.nama_lengkap || !data.jenis_kelamin || !data.tempat_lahir || !data.tanggal_lahir){
      alert('Mohon isi semua field yang wajib diisi (*).');
      return;
    }

    if(editingRowIndex !== null){
      formData[editingRowIndex] = data;
      alert('Data berhasil diperbarui.');
      editingRowIndex = null;
    } else {
      formData.push(data);
      alert('Data jemaah berhasil disimpan.');
    }

    refreshTable();
    saveData();
    form.reset();
    showMatrix();
  });

  tableBody.addEventListener('click', function(e){
    if(e.target.matches('.btn-delete')){
      const idx = parseInt(e.target.getAttribute('data-idx'));
      if(!confirm('Hapus data ini?')) return;
      formData.splice(idx, 1);
      saveData();
      refreshTable();
    } else if(e.target.matches('.btn-edit')){
      const idx = parseInt(e.target.getAttribute('data-idx'));
      const data = formData[idx];
      document.getElementById('id_jemaah').value = data.id_jemaah;
      document.getElementById('nomor_porsi').value = data.nomor_porsi;
      document.getElementById('nomor_paspor').value = data.nomor_paspor;
      document.getElementById('nama_lengkap').value = data.nama_lengkap;
      if(data.jenis_kelamin) {
        const jkRadio = document.querySelector(`input[name='jenis_kelamin'][value='${data.jenis_kelamin}']`);
        if(jkRadio) jkRadio.checked = true;
      }
      document.getElementById('tempat_lahir').value = data.tempat_lahir;
      document.getElementById('tanggal_lahir').value = data.tanggal_lahir;
      document.getElementById('umur').value = data.umur;
      document.getElementById('tanggal_pemeriksaan').value = data.tanggal_pemeriksaan;
      document.getElementById('total_pemeriksaan').value = data.total_pemeriksaan;
      document.getElementById('keluhan_terakhir').value = data.keluhan_terakhir;
      document.getElementById('golongan_darah').value = data.golongan_darah;
      if(data.status_perkawinan) {
        const spRadio = document.querySelector(`input[name='status_perkawinan'][value='${data.status_perkawinan}']`);
        if(spRadio) spRadio.checked = true;
      }
      document.getElementById('alamat_lengkap').value = data.alamat_lengkap;
      document.getElementById('provinsi_id').value = data.provinsi_id;
      document.getElementById('kabupaten_id').value = data.kabupaten_id;
      document.getElementById('kecamatan_kelurahan').value = data.kecamatan_kelurahan;
      document.getElementById('nomor_hp').value = data.nomor_hp;
      document.getElementById('kode_kloter').value = data.kode_kloter;
      document.getElementById('nomor_kloter').value = data.nomor_kloter;
      document.getElementById('embarkasi_id').value = data.embarkasi_id;
      document.getElementById('embarkasi_asal').value = data.embarkasi_asal;
      if(data.embarkasi_tujuan) {
        const etRadio = document.querySelector(`input[name='embarkasi_tujuan'][value='${data.embarkasi_tujuan}']`);
        if(etRadio) etRadio.checked = true;
      }
      if(data.gelombang_keberangkatan) {
        const gkRadio = document.querySelector(`input[name='gelombang_keberangkatan'][value='${data.gelombang_keberangkatan}']`);
        if(gkRadio) gkRadio.checked = true;
      }
      document.getElementById('tanggal_keberangkatan').value = data.tanggal_keberangkatan;
      document.getElementById('tanggal_pemulangan').value = data.tanggal_pemulangan;
      document.getElementById('hotel_madinah').value = data.hotel_madinah;
      document.getElementById('hotel_makkah').value = data.hotel_makkah;
      document.getElementById('sektor_daker_maktab').value = data.sektor_daker_maktab;
      editingRowIndex = idx;
      showForm();
    }
  });

  loadData();
  showMatrix();
});
