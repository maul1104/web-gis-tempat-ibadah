<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Detail Informasi';
$active = 'informasi';

$id_tempat = (int) user_tempat_id();
$id = get('id');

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
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>

<style>
  .detail-foto {
    width: 100%;
    max-height: 380px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Detail Informasi</h6>
      </div>

      <div class="card-body">

        <p class="text-sm mb-1 text-muted">Judul</p>
        <h6><?= e($data['judul']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Tanggal</p>
        <h6><?= e($data['tanggal'] ?? '-') ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Status</p>

        <?php if ($data['status'] === 'pending') : ?>
          <span class="badge bg-gradient-warning">Pending</span>
        <?php elseif ($data['status'] === 'disetujui') : ?>
          <span class="badge bg-gradient-success">Disetujui</span>
        <?php else : ?>
          <span class="badge bg-gradient-danger">Ditolak</span>
        <?php endif; ?>

        <hr>

        <p class="text-sm mb-1 text-muted">Dibuat Pada</p>
        <h6><?= e($data['created_at']) ?></h6>

        <p class="text-sm mb-1 text-muted mt-3">Terakhir Update</p>
        <h6><?= e($data['updated_at']) ?></h6>

        <div class="mt-4 d-flex gap-2">
          <a href="index.php" class="btn btn-light mb-0">
            Kembali
          </a>

          <a href="edit.php?id=<?= $data['id_informasi'] ?>" class="btn bg-gradient-warning mb-0">
            Edit
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-lg-8 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Isi Informasi / Kegiatan</h6>
      </div>

      <div class="card-body">

        <?php if (!empty($data['foto'])) : ?>
          <img 
            src="<?= BASE_URL ?>/../uploads/informasi/<?= e($data['foto']) ?>" 
            class="detail-foto mb-4"
            alt="Foto Informasi"
          >
        <?php else : ?>
          <div class="detail-foto bg-gradient-info mb-4 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-white" style="font-size: 60px;"></i>
          </div>
        <?php endif; ?>

        <p class="text-sm mb-0">
          <?= nl2br(e($data['isi'])) ?>
        </p>

      </div>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>