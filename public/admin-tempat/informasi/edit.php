<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Edit Informasi';
$active = 'informasi';

$id_tempat = (int) user_tempat_id();
$id = get('id');

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query = mysqli_query($conn, "
    SELECT *
    FROM informasi_tempat_ibadah
    WHERE id_informasi = '$id'
    AND id_tempat = $id_tempat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data informasi tidak ditemukan.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $judul = input('judul');
    $isi = input('isi');
    $tanggal = input('tanggal');
    $foto_name = $data['foto'];

    if ($judul == '' || $isi == '') {
        set_flash('danger', 'Judul dan isi informasi wajib diisi.');
        redirect('edit.php?id=' . $id);
    }

    if (!empty($_FILES['foto']['name'])) {
        $upload = upload_image($_FILES['foto'], 'informasi');

        if (!$upload['status']) {
            set_flash('danger', $upload['message']);
            redirect('edit.php?id=' . $id);
        }

        if (!empty($data['foto'])) {
            $old_file = UPLOAD_PATH . 'informasi/' . $data['foto'];

            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }

        $foto_name = $upload['file_name'];
    }

    $id = (int) $id;
    $judul = mysqli_real_escape_string($conn, $judul);
    $isi = mysqli_real_escape_string($conn, $isi);
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    $foto_name = mysqli_real_escape_string($conn, $foto_name);

    $tanggal_sql = !empty($tanggal) ? "'$tanggal'" : "NULL";

    $update = mysqli_query($conn, "
        UPDATE informasi_tempat_ibadah
        SET 
            judul = '$judul',
            isi = '$isi',
            tanggal = $tanggal_sql,
            foto = '$foto_name',
            status = 'pending'
        WHERE id_informasi = $id
        AND id_tempat = $id_tempat
    ");

    if ($update) {
        set_flash('success', 'Informasi berhasil diperbarui dan kembali menunggu verifikasi.');
        redirect('index.php');
    } else {
        set_flash('danger', 'Informasi gagal diperbarui.');
        redirect('edit.php?id=' . $id);
    }
}
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>

<style>
  .preview-foto {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">

      <div class="card-header pb-0">
        <h6>Edit Informasi / Kegiatan</h6>
        <p class="text-sm mb-0">
          Setelah informasi diedit, status akan kembali menjadi pending.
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
                  value="<?= e($data['judul']) ?>"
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
                  value="<?= e($data['tanggal']) ?>"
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
                  required
                ><?= e($data['isi']) ?></textarea>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Upload Foto Baru</label>
                <input 
                  type="file" 
                  name="foto" 
                  class="form-control"
                  accept=".jpg,.jpeg,.png"
                >
                <small class="text-muted">
                  Kosongkan jika tidak ingin mengganti foto.
                </small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label d-block">Foto Saat Ini</label>

              <?php if (!empty($data['foto'])) : ?>
                <img 
                  src="<?= BASE_URL ?>/../uploads/informasi/<?= e($data['foto']) ?>" 
                  class="preview-foto"
                  alt="Foto Informasi"
                >
              <?php else : ?>
                <div class="preview-foto bg-gradient-info d-flex align-items-center justify-content-center">
                  <i class="ni ni-single-copy-04 text-white" style="font-size: 45px;"></i>
                </div>
              <?php endif; ?>
            </div>

          </div>

          <div class="alert alert-warning text-white mt-3">
            Jika data diperbarui, status informasi akan kembali menjadi <strong>Pending</strong> untuk diverifikasi ulang oleh Super Admin.
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="index.php" class="btn btn-light mb-0">
              Kembali
            </a>

            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Perubahan
            </button>
          </div>

        </form>

      </div>

    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>