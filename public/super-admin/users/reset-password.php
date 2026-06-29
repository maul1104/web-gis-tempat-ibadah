<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Reset Password';
$active = 'users';

$id = get('id');

$query = get_user_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data admin tidak ditemukan.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $password = $_POST['password'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

    if ($password == '' || $konfirmasi_password == '') {
        set_flash('danger', 'Password wajib diisi.');
        redirect('reset-password.php?id=' . $id);
    }

    if ($password !== $konfirmasi_password) {
        set_flash('danger', 'Konfirmasi password tidak sesuai.');
        redirect('reset-password.php?id=' . $id);
    }

    $id = (int) $id;
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "
        UPDATE users
        SET password = '$password_hash'
        WHERE id_user = $id
    ");

    set_flash('success', 'Password admin berhasil direset.');
    redirect('index.php');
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
        <h6>Reset Password</h6>
        <p class="text-sm mb-0">
          Reset password untuk akun: <strong><?= e($data['nama']) ?></strong>
        </p>
      </div>

      <div class="card-body">
        <form method="POST">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input 
                  type="password" 
                  name="password" 
                  class="form-control"
                  placeholder="Masukkan password baru"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input 
                  type="password" 
                  name="konfirmasi_password" 
                  class="form-control"
                  placeholder="Ulangi password baru"
                  required
                >
              </div>
            </div>

          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-light mb-0">
              Kembali
            </a>

            <button type="submit" class="btn bg-gradient-info mb-0">
              Reset Password
            </button>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>