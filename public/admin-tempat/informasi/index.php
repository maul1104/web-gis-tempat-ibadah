<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Informasi / Kegiatan';
$active = 'informasi';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$data_informasi = mysqli_query($conn, "
    SELECT *
    FROM informasi_tempat_ibadah
    WHERE id_tempat = $id_tempat
    ORDER BY id_informasi DESC
");
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card mb-4">

      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6>Informasi / Kegiatan</h6>
          <p class="text-sm mb-0">
            Kelola informasi, kegiatan, pengumuman, dan hari raya tempat ibadah.
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Informasi
        </a>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Judul Informasi</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th width="22%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              <?php if (mysqli_num_rows($data_informasi) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_informasi)) : ?>

                  <tr>
                    <td>
                      <span class="text-secondary text-xs font-weight-bold">
                        <?= $no++ ?>
                      </span>
                    </td>

                    <td>
                      <div class="d-flex px-2 py-1">
                        <div>
                          <?php if (!empty($row['foto'])) : ?>
                            <img 
                              src="<?= BASE_URL ?>/../uploads/informasi/<?= e($row['foto']) ?>" 
                              class="avatar avatar-sm me-3"
                              alt="foto"
                            >
                          <?php else : ?>
                            <div class="avatar avatar-sm bg-gradient-info me-3 d-flex align-items-center justify-content-center">
                              <i class="ni ni-single-copy-04 text-white"></i>
                            </div>
                          <?php endif; ?>
                        </div>

                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="mb-0 text-sm">
                            <?= e($row['judul']) ?>
                          </h6>
                          <p class="text-xs text-secondary mb-0">
                            ID Informasi: <?= e($row['id_informasi']) ?>
                          </p>
                        </div>
                      </div>
                    </td>

                    <td>
                      <span class="text-sm">
                        <?= e($row['tanggal'] ?? '-') ?>
                      </span>
                    </td>

                    <td>
                      <?php if ($row['status'] === 'pending') : ?>
                        <span class="badge bg-gradient-warning">Pending</span>
                      <?php elseif ($row['status'] === 'disetujui') : ?>
                        <span class="badge bg-gradient-success">Disetujui</span>
                      <?php else : ?>
                        <span class="badge bg-gradient-danger">Ditolak</span>
                      <?php endif; ?>
                    </td>

                    <td class="text-center">
                      <a 
                        href="detail.php?id=<?= $row['id_informasi'] ?>"
                        class="btn btn-info btn-sm mb-0"
                      >
                        Detail
                      </a>

                      <a 
                        href="edit.php?id=<?= $row['id_informasi'] ?>"
                        class="btn btn-warning btn-sm mb-0"
                      >
                        Edit
                      </a>

                      <a 
                        href="hapus.php?id=<?= $row['id_informasi'] ?>"
                        class="btn btn-danger btn-sm mb-0"
                        onclick="return confirm('Yakin ingin menghapus informasi ini?')"
                      >
                        Hapus
                      </a>
                    </td>
                  </tr>

                <?php endwhile; ?>

              <?php else : ?>

                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    Data informasi / kegiatan belum tersedia.
                  </td>
                </tr>

              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>

    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>