<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Galeri Tempat Ibadah';
$active = 'galeri';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$data_galeri = mysqli_query($conn, "
    SELECT *
    FROM galeri_tempat_ibadah
    WHERE id_tempat = $id_tempat
    ORDER BY id_galeri DESC
");
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>

<style>
  .galeri-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card mb-4">

      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6>Galeri Tempat Ibadah</h6>
          <p class="text-sm mb-0">
            Kelola foto galeri tempat ibadah Anda.
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Foto
        </a>
      </div>

      <div class="card-body">

        <?php if (mysqli_num_rows($data_galeri) > 0) : ?>

          <div class="row">

            <?php while ($row = mysqli_fetch_assoc($data_galeri)) : ?>

              <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">

                  <img
                    src="<?= BASE_URL ?>/../uploads/galeri/<?= e($row['foto']) ?>"
                    class="galeri-img"
                    alt="Foto Galeri"
                  >

                  <div class="card-body">

                    <p class="text-sm mb-3">
                      <?= e($row['keterangan'] ?? 'Tidak ada keterangan') ?>
                    </p>

                    <p class="text-xs text-secondary mb-3">
                      Diunggah: <?= e($row['created_at']) ?>
                    </p>

                    <div class="d-flex justify-content-end">
                      <a
                        href="hapus.php?id=<?= $row['id_galeri'] ?>"
                        class="btn btn-danger btn-sm mb-0"
                        onclick="return confirm('Yakin ingin menghapus foto ini?')"
                      >
                        Hapus
                      </a>
                    </div>

                  </div>

                </div>
              </div>

            <?php endwhile; ?>

          </div>

        <?php else : ?>

          <div class="text-center py-5">
            <div class="mb-3">
              <i class="ni ni-image text-info" style="font-size: 60px;"></i>
            </div>

            <h6>Belum Ada Foto Galeri</h6>
            <p class="text-sm text-muted">
              Silakan tambahkan foto galeri tempat ibadah.
            </p>

            <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
              Tambah Foto
            </a>
          </div>

        <?php endif; ?>

      </div>

    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>