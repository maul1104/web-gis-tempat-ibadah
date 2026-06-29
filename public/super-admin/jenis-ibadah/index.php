<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Jenis Ibadah';
$active = 'jenis_ibadah';

$data_jenis = get_all_jenis_ibadah();
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<div class="row">
  <div class="col-12">

    <div class="card mb-4">

      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6>Data Jenis Ibadah</h6>
          <p class="text-sm mb-0">
            Kelola kategori tempat ibadah
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Data
        </a>
      </div>

      <div class="card-body px-0 pt-0 pb-2">

        <?php flash(); ?>

        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">

            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Jenis</th>
                <th>Agama</th>
                <th width="15%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>

              <?php if (mysqli_num_rows($data_jenis) > 0) : ?>

                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_jenis)) : ?>

                  <tr>

                    <td>
                      <span class="text-secondary text-xs font-weight-bold">
                        <?= $no++ ?>
                      </span>
                    </td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['nama_jenis']) ?>
                      </p>
                    </td>

                    <td>
                      <span class="badge bg-gradient-success">
                        <?= e($row['agama']) ?>
                      </span>
                    </td>

                    <td class="text-center">

                      <a 
                        href="edit.php?id=<?= $row['id_jenis'] ?>"
                        class="btn btn-warning btn-sm mb-0"
                      >
                        <i class="ni ni-ruler-pencil me-1"></i>
                        Edit
                      </a>

                      <a 
                        href="hapus.php?id=<?= $row['id_jenis'] ?>"
                        class="btn btn-danger btn-sm mb-0"
                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                      >
                        <i class="ni ni-fat-remove me-1"></i>
                        Hapus
                      </a>

                    </td>

                  </tr>

                <?php endwhile; ?>

              <?php else : ?>

                <tr>
                  <td colspan="4" class="text-center text-muted py-4">
                    Data jenis ibadah belum tersedia.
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