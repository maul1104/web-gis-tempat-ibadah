<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Admin Tempat Ibadah';
$active = 'users';

$data_users = get_all_users();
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
          <h6>Data Admin Tempat Ibadah</h6>
          <p class="text-sm mb-0">
            Kelola akun admin untuk masing-masing tempat ibadah.
          </p>
        </div>

        <a href="tambah.php" class="btn bg-gradient-info btn-sm mb-0">
          <i class="ni ni-fat-add me-1"></i>
          Tambah Admin
        </a>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Admin</th>
                <th>Username</th>
                <th>Role</th>
                <th>Tempat Ibadah</th>
                <th>Status</th>
                <th width="18%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>

              <?php if (mysqli_num_rows($data_users) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_users)) : ?>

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
                            <i class="ni ni-circle-08 text-white"></i>
                          </div>
                        </div>

                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="mb-0 text-sm">
                            <?= e($row['nama']) ?>
                          </h6>
                          <p class="text-xs text-secondary mb-0">
                            ID User: <?= e($row['id_user']) ?>
                          </p>
                        </div>
                      </div>
                    </td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['username']) ?>
                      </p>
                    </td>

                    <td>
                      <?php if ($row['role'] === 'super_admin') : ?>
                        <span class="badge bg-gradient-primary">
                          Super Admin
                        </span>
                      <?php else : ?>
                        <span class="badge bg-gradient-info">
                          Admin Tempat
                        </span>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if (!empty($row['nama_tempat'])) : ?>
                        <p class="text-sm font-weight-bold mb-0">
                          <?= e($row['nama_tempat']) ?>
                        </p>
                      <?php else : ?>
                        <span class="text-xs text-secondary">
                          Tidak terhubung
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
                        href="edit.php?id=<?= $row['id_user'] ?>"
                        class="btn btn-warning btn-sm mb-0"
                      >
                        Edit
                      </a>

                      <a 
                        href="reset-password.php?id=<?= $row['id_user'] ?>"
                        class="btn btn-secondary btn-sm mb-0"
                      >
                        Reset
                      </a>

                      <?php if ($row['id_user'] != user_id()) : ?>
                        <a 
                          href="hapus.php?id=<?= $row['id_user'] ?>"
                          class="btn btn-danger btn-sm mb-0"
                          onclick="return confirm('Yakin ingin menghapus user ini?')"
                        >
                          Hapus
                        </a>
                      <?php else : ?>
                        <button class="btn btn-primary btn-sm mb-0" disabled>
                          Aktif
                        </button>
                      <?php endif; ?>
                    </td>
                  </tr>

                <?php endwhile; ?>

              <?php else : ?>

                <tr>
                  <td colspan="7" class="text-center text-muted py-4">
                    Data admin belum tersedia.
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