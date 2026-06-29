<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Edit Admin';
$active = 'users';

$id = get('id');

$query = get_user_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data admin tidak ditemukan.');
    redirect('index.php');
}

$tempat_ibadah = mysqli_query($conn, "
    SELECT 
        id_tempat,
        nama_tempat
    FROM tempat_ibadah
    WHERE status = 'aktif'
    ORDER BY nama_tempat ASC
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama = input('nama');
    $username = input('username');
    $role = input('role');
    $status = input('status');
    $id_tempat = input('id_tempat');

    if (
        $nama == '' ||
        $username == '' ||
        $role == '' ||
        $status == ''
    ) {
        set_flash('danger', 'Semua field wajib diisi.');
        redirect('edit.php?id=' . $id);
    }

    if ($role === 'admin_tempat' && $id_tempat == '') {
        set_flash('danger', 'Tempat ibadah wajib dipilih untuk admin tempat ibadah.');
        redirect('edit.php?id=' . $id);
    }

    if ($role === 'super_admin') {
        $id_tempat = null;
    }

    $id = (int) $id;
    $username_safe = mysqli_real_escape_string($conn, $username);

    $cek_username = mysqli_query($conn, "
        SELECT id_user 
        FROM users 
        WHERE username = '$username_safe'
        AND id_user != $id
    ");

    if (mysqli_num_rows($cek_username) > 0) {
        set_flash('danger', 'Username sudah digunakan oleh user lain.');
        redirect('edit.php?id=' . $id);
    }

    if ($role === 'admin_tempat') {
        $id_tempat_check = (int) $id_tempat;

        $cek_tempat = mysqli_query($conn, "
            SELECT id_tempat 
            FROM tempat_ibadah 
            WHERE id_tempat = $id_tempat_check
            AND status = 'aktif'
        ");

        if (mysqli_num_rows($cek_tempat) == 0) {
            set_flash('danger', 'Tempat ibadah tidak valid atau nonaktif.');
            redirect('edit.php?id=' . $id);
        }
    }

    $nama = mysqli_real_escape_string($conn, $nama);
    $username = mysqli_real_escape_string($conn, $username);
    $role = mysqli_real_escape_string($conn, $role);
    $status = mysqli_real_escape_string($conn, $status);

    $id_tempat_sql = !empty($id_tempat) ? (int) $id_tempat : "NULL";

    $update = mysqli_query($conn, "
        UPDATE users SET
            nama = '$nama',
            username = '$username',
            role = '$role',
            id_tempat = $id_tempat_sql,
            status = '$status'
        WHERE id_user = $id
    ");

    if ($update) {
        set_flash('success', 'Data admin berhasil diperbarui.');
        redirect('index.php');
    } else {
        set_flash('danger', 'Data admin gagal diperbarui.');
        redirect('edit.php?id=' . $id);
    }
}
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">

      <div class="card-header pb-0">
        <h6>Edit Admin</h6>
        <p class="text-sm mb-0">
          Perbarui data akun admin atau super admin.
        </p>
      </div>

      <div class="card-body">

        <form method="POST">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input 
                  type="text" 
                  name="nama" 
                  class="form-control" 
                  value="<?= e($data['nama']) ?>"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input 
                  type="text" 
                  name="username" 
                  class="form-control" 
                  value="<?= e($data['username']) ?>"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" id="role" class="form-control" required>
                  <option value="">-- Pilih Role --</option>
                  <option value="super_admin" <?= $data['role'] === 'super_admin' ? 'selected' : '' ?>>
                    Super Admin
                  </option>
                  <option value="admin_tempat" <?= $data['role'] === 'admin_tempat' ? 'selected' : '' ?>>
                    Admin Tempat Ibadah
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Status Akun</label>
                <select name="status" class="form-control" required>
                  <option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : '' ?>>
                    Aktif
                  </option>
                  <option value="nonaktif" <?= $data['status'] === 'nonaktif' ? 'selected' : '' ?>>
                    Nonaktif
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-12" id="tempat-wrapper" style="display: none;">
              <div class="mb-3">
                <label class="form-label">Tempat Ibadah yang Dikelola</label>

                <select name="id_tempat" id="id_tempat" class="form-control">
                  <option value="">-- Pilih Tempat Ibadah --</option>

                  <?php while ($tempat = mysqli_fetch_assoc($tempat_ibadah)) : ?>
                    <option 
                      value="<?= $tempat['id_tempat'] ?>"
                      <?= $data['id_tempat'] == $tempat['id_tempat'] ? 'selected' : '' ?>
                    >
                      <?= e($tempat['nama_tempat']) ?>
                    </option>
                  <?php endwhile; ?>

                </select>

                <small class="text-muted">
                  Pilih tempat ibadah jika role adalah Admin Tempat Ibadah.
                </small>
              </div>
            </div>

          </div>

          <div class="alert alert-info text-white">
            Password tidak diubah dari halaman ini. Untuk mengganti password, gunakan halaman reset password.
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-light mb-0">
              Kembali
            </a>

            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Perubahan
            </button>
          </div>

        </form>

      </div>

    </div>

  </div>
</div>

<script>
  const roleSelect = document.getElementById('role');
  const tempatWrapper = document.getElementById('tempat-wrapper');
  const tempatSelect = document.getElementById('id_tempat');

  function toggleTempatIbadah() {
    if (roleSelect.value === 'admin_tempat') {
      tempatWrapper.style.display = 'block';
      tempatSelect.setAttribute('required', 'required');
    } else {
      tempatWrapper.style.display = 'none';
      tempatSelect.removeAttribute('required');
      tempatSelect.value = '';
    }
  }

  roleSelect.addEventListener('change', toggleTempatIbadah);
  toggleTempatIbadah();
</script>

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>