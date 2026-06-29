<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Tambah Informasi';
$active = 'informasi';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $judul = input('judul');
    $isi = input('isi');
    $tanggal = input('tanggal');

    if ($judul == '' || $isi == '') {
        set_flash('danger', 'Judul dan isi informasi wajib diisi.');
        redirect('tambah.php');
    }

    $foto_name = null;

    if (!empty($_FILES['foto']['name'])) {
        $upload = upload_image($_FILES['foto'], 'informasi');

        if (!$upload['status']) {
            set_flash('danger', $upload['message']);
            redirect('tambah.php');
        }

        $foto_name = $upload['file_name'];
    }

    $judul = mysqli_real_escape_string($conn, $judul);
    $isi = mysqli_real_escape_string($conn, $isi);
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    $foto_name = mysqli_real_escape_string($conn, $foto_name);

    $tanggal_sql = !empty($tanggal) ? "'$tanggal'" : "NULL";

    $simpan = mysqli_query($conn, "
        INSERT INTO informasi_tempat_ibadah (
            id_tempat,
            judul,
            isi,
            foto,
            tanggal,
            status
        ) VALUES (
            $id_tempat,
            '$judul',
            '$isi',
            '$foto_name',
            $tanggal_sql,
            'pending'
        )
    ");

    if ($simpan) {
        set_flash('success', 'Informasi berhasil ditambahkan dan menunggu verifikasi Super Admin.');
        redirect('index.php');
    } else {
        set_flash('danger', 'Informasi gagal ditambahkan.');
        redirect('tambah.php');
    }
}
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">

      <div class="card-header pb-0">
        <h6>Tambah Informasi / Kegiatan</h6>
        <p class="text-sm mb-0">
          Tambahkan informasi, kegiatan, pengumuman, atau hari raya tempat ibadah.
        </p>
      </div>

      <div class="card-body">

        <form method="POST" enctype="multipart/form-data">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-8">
              <div class="mb-3">
                <label class="form-label">Judul Informasi</label>
                <input 
                  type="text" 
                  name="judul" 
                  class="form-control"
                  placeholder="Contoh: Perayaan Hari Raya"
                  required
                >
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input 
                  type="date" 
                  name="tanggal" 
                  class="form-control"
                >
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Isi Informasi</label>
                <textarea 
                  name="isi" 
                  class="form-control" 
                  rows="7"
                  placeholder="Tulis isi informasi atau kegiatan..."
                  required
                ></textarea>
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Foto Informasi</label>
                <input 
                  type="file" 
                  name="foto" 
                  class="form-control"
                  accept=".jpg,.jpeg,.png"
                >
                <small class="text-muted">
                  Opsional. Format jpg, jpeg, atau png.
                </small>
              </div>
            </div>

          </div>

          <div class="alert alert-info text-white">
            Informasi yang ditambahkan akan berstatus <strong>Pending</strong> sampai diverifikasi oleh Super Admin.
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-light mb-0">
              Kembali
            </a>

            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Informasi
            </button>
          </div>

        </form>

      </div>

    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>