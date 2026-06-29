<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Detail Jadwal Ibadah';
$active = 'jadwal';

$id_tempat = (int) user_tempat_id();
$id = get('id');

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query = mysqli_query($conn, "
    SELECT *
    FROM jadwal_ibadah
    WHERE id_jadwal = '$id'
    AND id_tempat = $id_tempat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data jadwal ibadah tidak ditemukan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header pb-0">
        <h6>Detail Jadwal Ibadah</h6>
      </div>

      <div class="card-body">

        <p class="text-sm mb-1 text-muted">Nama Jadwal</p>
        <h6><?= e($data['nama_jadwal']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Hari</p>
        <h6><?= e($data['hari'] ?: '-') ?></h6>

        <p class="text-sm mb-1 text-muted mt-3">Tanggal Khusus</p>
        <h6><?= e($data['tanggal'] ?: '-') ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Jam</p>
        <h6>
          <?= e($data['jam_mulai']) ?>
          <?php if (!empty($data['jam_selesai'])) : ?>
            - <?= e($data['jam_selesai']) ?>
          <?php endif; ?>
        </h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Status</p>
        <?php if ($data['status'] === 'aktif') : ?>
          <span class="badge bg-gradient-success">Aktif</span>
        <?php else : ?>
          <span class="badge bg-gradient-secondary">Nonaktif</span>
        <?php endif; ?>

        <hr>

        <p class="text-sm mb-1 text-muted">Keterangan</p>
        <p class="text-sm mb-0">
          <?= nl2br(e($data['keterangan'] ?: '-')) ?>
        </p>

        <div class="mt-4 d-flex gap-2">
          <a href="index.php" class="btn btn-light mb-0">Kembali</a>
          <a href="edit.php?id=<?= $data['id_jadwal'] ?>" class="btn bg-gradient-warning mb-0">Edit</a>
        </div>

      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>