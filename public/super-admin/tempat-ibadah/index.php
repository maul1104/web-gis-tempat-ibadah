<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Data Tempat Ibadah';
$active = 'tempat_ibadah';

$data_tempat = get_all_tempat_ibadah();
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card mb-4">

      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6>Data Tempat Ibadah</h6>
          <p class="text-sm mb-0">
            Kelola data lokasi tempat ibadah beserta koordinat GIS.
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Tempat Ibadah
        </a>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Tempat Ibadah</th>
                <th>Jenis</th>
                <th>Wilayah</th>
                <th>Koordinat</th>
                <th>Status</th>
                <th width="20%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              <?php if (mysqli_num_rows($data_tempat) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_tempat)) : ?>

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
                              src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($row['foto']) ?>" 
                              class="avatar avatar-sm me-3"
                              alt="foto"
                            >
                          <?php else : ?>
                            <div class="avatar avatar-sm bg-gradient-info me-3 d-flex align-items-center justify-content-center">
                              <i class="ni ni-shop text-white"></i>
                            </div>
                          <?php endif; ?>
                        </div>

                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="mb-0 text-sm">
                            <?= e($row['nama_tempat']) ?>
                          </h6>
                          <p class="text-xs text-secondary mb-0">
                            <?= e($row['alamat']) ?>
                          </p>
                        </div>
                      </div>
                    </td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['nama_jenis'] ?? '-') ?>
                      </p>
                      <p class="text-xs text-secondary mb-0">
                        <?= e($row['agama'] ?? '-') ?>
                      </p>
                    </td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['nama_distrik'] ?? '-') ?>
                      </p>
                      <p class="text-xs text-secondary mb-0">
                        <?= e($row['nama_kelurahan'] ?? '-') ?>
                      </p>
                    </td>

                    <td>
                      <?php if (!empty($row['latitude']) && !empty($row['longitude'])) : ?>
                        <span class="badge bg-gradient-success">
                          Tersedia
                        </span>
                        <!--<p class="text-xs text-secondary mb-0 mt-1">
                          <?= e($row['latitude']) ?>, <?= e($row['longitude']) ?>
                        </p>-->
                      <?php else : ?>
                        <span class="badge bg-gradient-secondary">
                          Belum Ada
                        </span>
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
                        href="detail.php?id=<?= $row['id_tempat'] ?>"
                        class="btn btn-info btn-sm mb-0"
                      >
                        Detail
                      </a>

                      <a 
                        href="edit.php?id=<?= $row['id_tempat'] ?>"
                        class="btn btn-warning btn-sm mb-0"
                      >
                        Edit
                      </a>

                      <a 
                        href="hapus.php?id=<?= $row['id_tempat'] ?>"
                        class="btn btn-danger btn-sm mb-0"
                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                      >
                        Hapus
                      </a>
                    </td>
                  </tr>

                <?php endwhile; ?>

              <?php else : ?>

                <tr>
                  <td colspan="7" class="text-center text-muted py-4">
                    Data tempat ibadah belum tersedia.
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

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>