<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Jadwal Ibadah';
$active = 'jadwal';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$data_jadwal = mysqli_query($conn, "
    SELECT *
    FROM jadwal_ibadah
    WHERE id_tempat = $id_tempat
    ORDER BY 
        FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'),
        jam_mulai ASC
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
          <h6>Jadwal Ibadah</h6>
          <p class="text-sm mb-0">
            Kelola jadwal ibadah untuk tempat ibadah Anda.
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Jadwal
        </a>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Jadwal</th>
                <th>Hari / Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
                <th width="22%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              <?php if (mysqli_num_rows($data_jadwal) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_jadwal)) : ?>

                  <tr>
                    <td>
                      <span class="text-secondary text-xs font-weight-bold">
                        <?= $no++ ?>
                      </span>
                    </td>

                    <td>
                      <div class="d-flex px-2 py-1">
                        <div>
                          <div class="avatar avatar-sm bg-gradient-info me-3 d-flex align-items-center justify-content-center">
                            <i class="ni ni-calendar-grid-58 text-white"></i>
                          </div>
                        </div>

                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="mb-0 text-sm">
                            <?= e($row['nama_jadwal']) ?>
                          </h6>
                          <p class="text-xs text-secondary mb-0">
                            ID Jadwal: <?= e($row['id_jadwal']) ?>
                          </p>
                        </div>
                      </div>
                    </td>

                    <td>
                      <?php if (!empty($row['hari'])) : ?>
                        <span class="badge bg-gradient-info">
                          <?= e($row['hari']) ?>
                        </span>
                      <?php endif; ?>

                      <?php if (!empty($row['tanggal'])) : ?>
                        <p class="text-xs text-secondary mb-0 mt-1">
                          <?= e($row['tanggal']) ?>
                        </p>
                      <?php endif; ?>

                      <?php if (empty($row['hari']) && empty($row['tanggal'])) : ?>
                        <span class="text-xs text-secondary">-</span>
                      <?php endif; ?>
                    </td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['jam_mulai']) ?>
                      </p>

                      <?php if (!empty($row['jam_selesai'])) : ?>
                        <p class="text-xs text-secondary mb-0">
                          s/d <?= e($row['jam_selesai']) ?>
                        </p>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if ($row['status'] === 'aktif') : ?>
                        <span class="badge bg-gradient-success">Aktif</span>
                      <?php else : ?>
                        <span class="badge bg-gradient-secondary">Nonaktif</span>
                      <?php endif; ?>
                    </td>

                    <td class="text-center">
                      <a 
                        href="detail.php?id=<?= $row['id_jadwal'] ?>"
                        class="btn btn-info btn-sm mb-0"
                      >
                        Detail
                      </a>

                      <a 
                        href="edit.php?id=<?= $row['id_jadwal'] ?>"
                        class="btn btn-warning btn-sm mb-0"
                      >
                        Edit
                      </a>

                      <a 
                        href="hapus.php?id=<?= $row['id_jadwal'] ?>"
                        class="btn btn-danger btn-sm mb-0"
                        onclick="return confirm('Yakin ingin menghapus jadwal ini?')"
                      >
                        Hapus
                      </a>
                    </td>
                  </tr>

                <?php endwhile; ?>

              <?php else : ?>

                <tr>
                  <td colspan="6" class="text-center text-muted py-4">
                    Data jadwal ibadah belum tersedia.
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