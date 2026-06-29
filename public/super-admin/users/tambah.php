<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Tambah Admin';
$active = 'users';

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
    $password = $_POST['password'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';
    $role = input('role');
    $status = input('status');
    $id_tempat = input('id_tempat');

    if (
        $nama == '' ||
        $username == '' ||
        $password == '' ||
        $konfirmasi_password == '' ||
        $role == '' ||
        $status == ''
    ) {
        set_flash('danger', 'Semua field wajib diisi.');
        redirect('tambah.php');
    }

    if ($password !== $konfirmasi_password) {
        set_flash('danger', 'Konfirmasi password tidak sesuai.');
        redirect('tambah.php');
    }

    if ($role === 'admin_tempat' && $id_tempat == '') {
        set_flash('danger', 'Tempat ibadah wajib dipilih untuk admin tempat ibadah.');
        redirect('tambah.php');
    }

    if ($role === 'super_admin') {
        $id_tempat = null;
    }

    $username_safe = mysqli_real_escape_string($conn, $username);

    $cek_username = mysqli_query($conn, "
        SELECT id_user 
        FROM users 
        WHERE username = '$username_safe'
    ");

    if (mysqli_num_rows($cek_username) > 0) {
        set_flash('danger', 'Username sudah digunakan.');
        redirect('tambah.php');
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
            redirect('tambah.php');
        }
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $nama = mysqli_real_escape_string($conn, $nama);
    $username = mysqli_real_escape_string($conn, $username);
    $role = mysqli_real_escape_string($conn, $role);
    $status = mysqli_real_escape_string($conn, $status);

    $id_tempat_sql = !empty($id_tempat) ? (int) $id_tempat : "NULL";

    $simpan = mysqli_query($conn, "
        INSERT INTO users (
            nama,
            username,
            password,
            role,
            id_tempat,
            status
        ) VALUES (
            '$nama',
            '$username',
            '$password_hash',
            '$role',
            $id_tempat_sql,
            '$status'
        )
    ");

    if ($simpan) {
        set_flash('success', 'Data admin berhasil ditambahkan.');
        redirect('index.php');
    } else {
        set_flash('danger', 'Data admin gagal ditambahkan.');
        redirect('tambah.php');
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
        <h6>Tambah Admin</h6>
        <p class="text-sm mb-0">
          Tambahkan akun super admin atau admin khusus tempat ibadah.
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
                  placeholder="Contoh: Ahmad Fauzi"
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
                  placeholder="Contoh: adminmasjid"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input 
                  type="password" 
                  name="password" 
                  class="form-control" 
                  placeholder="Masukkan password"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input 
                  type="password" 
                  name="konfirmasi_password" 
                  class="form-control" 
                  placeholder="Ulangi password"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" id="role" class="form-control" required>
                  <option value="">-- Pilih Role --</option>
                  <option value="super_admin">Super Admin</option>
                  <option value="admin_tempat">Admin Tempat Ibadah</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Status Akun</label>
                <select name="status" class="form-control" required>
                  <option value="aktif">Aktif</option>
                  <option value="nonaktif">Nonaktif</option>
                </select>
              </div>
            </div>

            <div class="col-md-12" id="tempat-wrapper" style="display: none;">
              <div class="mb-3">
                <label class="form-label">Tempat Ibadah yang Dikelola</label>

                <select name="id_tempat" id="id_tempat" class="form-control">
                  <option value="">-- Pilih Tempat Ibadah --</option>

                  <?php while ($tempat = mysqli_fetch_assoc($tempat_ibadah)) : ?>
                    <option value="<?= $tempat['id_tempat'] ?>">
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

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-light mb-0">
              Kembali
            </a>

            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Data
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