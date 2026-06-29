<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/role_admin_tempat.php';

$page_title = 'Edit Profil Tempat';
$active = 'profil';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query = get_tempat_ibadah_by_id($id_tempat);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data tempat ibadah tidak ditemukan.');
    redirect(BASE_URL . '/auth/logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $deskripsi = input('deskripsi');
    $foto_name = $data['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $upload = upload_image($_FILES['foto'], 'tempat-ibadah');

        if (!$upload['status']) {
            set_flash('danger', $upload['message']);
            redirect('edit-profil.php');
        }

        if (!empty($data['foto'])) {
            $old_file = UPLOAD_PATH . 'tempat-ibadah/' . $data['foto'];

            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }

        $foto_name = $upload['file_name'];
    }

    $deskripsi = mysqli_real_escape_string($conn, $deskripsi);
    $foto_name = mysqli_real_escape_string($conn, $foto_name);

    $update = mysqli_query($conn, "
        UPDATE tempat_ibadah
        SET 
            deskripsi = '$deskripsi',
            foto = '$foto_name'
        WHERE id_tempat = $id_tempat
    ");

    if ($update) {
        set_flash('success', 'Profil tempat ibadah berhasil diperbarui.');
        redirect('profil-tempat.php');
    } else {
        set_flash('danger', 'Profil gagal diperbarui.');
        redirect('edit-profil.php');
    }
}
?>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/header.php'; ?>

<style>
  .preview-foto {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header pb-0">
        <h6>Edit Profil Tempat Ibadah</h6>
        <p class="text-sm mb-0">
          Admin hanya dapat mengubah foto dan deskripsi tempat ibadah.
        </p>
      </div>

      <div class="card-body">

        <div class="alert alert-info text-white">
          Nama, jenis, wilayah, dan titik lokasi hanya dapat diubah oleh Super Admin.
        </div>

        <form method="POST" enctype="multipart/form-data">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Nama Tempat Ibadah</label>
                <input 
                  type="text" 
                  class="form-control"
                  value="<?= e($data['nama_tempat']) ?>"
                  disabled
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Jenis / Agama</label>
                <input 
                  type="text" 
                  class="form-control"
                  value="<?= e(($data['nama_jenis'] ?? '-') . ' - ' . ($data['agama'] ?? '-')) ?>"
                  disabled
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Distrik</label>
                <input 
                  type="text" 
                  class="form-control"
                  value="<?= e($data['nama_distrik'] ?? '-') ?>"
                  disabled
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Kelurahan / Kampung</label>
                <input 
                  type="text" 
                  class="form-control"
                  value="<?= e($data['nama_kelurahan'] ?? '-') ?>"
                  disabled
                >
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" rows="3" disabled><?= e($data['alamat'] ?? '-') ?></textarea>
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea 
                  name="deskripsi" 
                  class="form-control" 
                  rows="5"
                  placeholder="Masukkan deskripsi tempat ibadah"
                ><?= e($data['deskripsi'] ?? '') ?></textarea>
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
                  Format jpg, jpeg, png. Maksimal sesuai pengaturan upload helper.
                </small>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label d-block">Foto Saat Ini</label>

              <?php if (!empty($data['foto'])) : ?>
                <img 
                  src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($data['foto']) ?>" 
                  class="preview-foto"
                  alt="Foto Tempat Ibadah"
                >
              <?php else : ?>
                <div class="preview-foto bg-gradient-info d-flex align-items-center justify-content-center">
                  <i class="ni ni-shop text-white" style="font-size: 45px;"></i>
                </div>
              <?php endif; ?>
            </div>

          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="profil-tempat.php" class="btn btn-light mb-0">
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

<?php require_once __DIR__ . '/../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/scripts.php'; ?>