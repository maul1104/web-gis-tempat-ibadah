<?php
require_once __DIR__ . '/../../../../app/config/init.php';
require_once __DIR__ . '/../../../../app/middleware/role_super_admin.php';

$page_title = 'Data Kelurahan / Kampung';
$active = 'kelurahan';

$data_kelurahan = get_all_kelurahan();
?>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card mb-4">

      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6>Data Kelurahan / Kampung</h6>
          <p class="text-sm mb-0">
            Kelola data kelurahan atau kampung berdasarkan distrik.
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Data
        </a>
      </div>

      <div class="card-body px-0 pt-0 pb-2">

        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">

            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Kelurahan / Kampung</th>
                <th>Distrik</th>
                <th width="18%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>

              <?php if (mysqli_num_rows($data_kelurahan) > 0) : ?>

                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_kelurahan)) : ?>

                  <tr>
                    <td>
                      <span class="text-secondary text-xs font-weight-bold">
                        <?= $no++ ?>
                      </span>
                    </td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['nama_kelurahan']) ?>
                      </p>
                    </td>

                    <td>
                      <span class="badge bg-gradient-info">
                        <?= e($row['nama_distrik']) ?>
                      </span>
                    </td>

                    <td class="text-center">
                      <a 
                        href="detail.php?id=<?= $row['id_kelurahan'] ?>"
                        class="btn btn-info btn-sm mb-0"
                        >
                        Detail
                      </a>
                      <a 
                        href="edit.php?id=<?= $row['id_kelurahan'] ?>"
                        class="btn btn-warning btn-sm mb-0"
                      >
                        Edit
                      </a>

                      <a 
                        href="hapus.php?id=<?= $row['id_kelurahan'] ?>"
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
                  <td colspan="4" class="text-center text-muted py-4">
                    Data kelurahan / kampung belum tersedia.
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

<?php require_once __DIR__ . '/../../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/scripts.php'; ?>