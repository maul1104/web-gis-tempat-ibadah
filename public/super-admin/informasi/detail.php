<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Detail Informasi';
$active = 'informasi';

$id = get('id');

$query = mysqli_query($conn, "
    SELECT 
        informasi_tempat_ibadah.*,
        tempat_ibadah.nama_tempat,
        tempat_ibadah.alamat
    FROM informasi_tempat_ibadah
    JOIN tempat_ibadah 
        ON informasi_tempat_ibadah.id_tempat = tempat_ibadah.id_tempat
    WHERE informasi_tempat_ibadah.id_informasi = '$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data informasi tidak ditemukan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>

<style>
  .detail-foto {
    width: 100%;
    max-height: 350px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Informasi Tempat Ibadah</h6>
      </div>

      <div class="card-body">

        <p class="text-sm mb-1 text-muted">Tempat Ibadah</p>
        <h6><?= e($data['nama_tempat']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Alamat</p>
        <p class="text-sm"><?= e($data['alamat'] ?? '-') ?></p>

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

        <div class="mt-4 d-flex gap-2">
          <a href="index.php" class="btn btn-light mb-0">
            Kembali
          </a>

          <?php if ($data['status'] !== 'disetujui') : ?>
            <a 
              href="verifikasi.php?id=<?= $data['id_informasi'] ?>&status=disetujui"
              class="btn bg-gradient-success mb-0"
              onclick="return confirm('Setujui informasi ini?')"
            >
              Setujui
            </a>
          <?php endif; ?>

          <?php if ($data['status'] !== 'ditolak') : ?>
            <a 
              href="verifikasi.php?id=<?= $data['id_informasi'] ?>&status=ditolak"
              class="btn bg-gradient-danger mb-0"
              onclick="return confirm('Tolak informasi ini?')"
            >
              Tolak
            </a>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>

  <div class="col-lg-8 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6><?= e($data['judul']) ?></h6>
      </div>

      <div class="card-body">

        <?php if (!empty($data['foto'])) : ?>
          <img 
            src="<?= BASE_URL ?>/../uploads/informasi/<?= e($data['foto']) ?>" 
            class="detail-foto mb-4"
            alt="Foto Informasi"
          >
        <?php endif; ?>

        <p class="text-sm mb-0">
          <?= nl2br(e($data['isi'])) ?>
        </p>

      </div>
    </div>
  </div>

</div>

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>