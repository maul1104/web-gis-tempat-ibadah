<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/role_admin_tempat.php';

$page_title = 'Profil Admin';
$active = '';

$id_user = (int) user_id();

$query = mysqli_query($conn, "
    SELECT 
        users.*,
        tempat_ibadah.nama_tempat
    FROM users
    LEFT JOIN tempat_ibadah 
        ON users.id_tempat = tempat_ibadah.id_tempat
    WHERE users.id_user = $id_user
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data profil tidak ditemukan.');
    redirect(BASE_URL . '/auth/logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama = input('nama');
    $username = input('username');

    if ($nama == '' || $username == '') {
        set_flash('danger', 'Nama dan username wajib diisi.');
        redirect('profil.php');
    }

    $nama = mysqli_real_escape_string($conn, $nama);
    $username = mysqli_real_escape_string($conn, $username);

    $cek_username = mysqli_query($conn, "
        SELECT id_user
        FROM users
        WHERE username = '$username'
        AND id_user != $id_user
    ");

    if (mysqli_num_rows($cek_username) > 0) {
        set_flash('danger', 'Username sudah digunakan oleh akun lain.');
        redirect('profil.php');
    }

    mysqli_query($conn, "
        UPDATE users
        SET 
            nama = '$nama',
            username = '$username'
        WHERE id_user = $id_user
    ");

    $_SESSION['nama'] = $nama;
    $_SESSION['username'] = $username;

    set_flash('success', 'Profil admin berhasil diperbarui.');
    redirect('profil.php');
}
?>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">

      <div class="card-header pb-0">
        <h6>Informasi Akun</h6>
      </div>

      <div class="card-body text-center">

        <div class="avatar avatar-xl bg-gradient-info mb-3 d-flex align-items-center justify-content-center mx-auto">
          <i class="ni ni-circle-08 text-white" style="font-size: 35px;"></i>
        </div>

        <h5 class="mb-1">
          <?= e($data['nama']) ?>
        </h5>

        <p class="text-sm text-secondary mb-3">
          <?= e($data['username']) ?>
        </p>

        <span class="badge bg-gradient-info">
          Admin Tempat Ibadah
        </span>

        <hr>

        <p class="text-sm mb-1 text-muted">
          Tempat Ibadah yang Dikelola
        </p>

        <h6>
          <?= e($data['nama_tempat'] ?? 'Belum Terhubung') ?>
        </h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Status Akun</p>

        <?php if ($data['status'] === 'aktif') : ?>
          <span class="badge bg-gradient-success">Aktif</span>
        <?php else : ?>
          <span class="badge bg-gradient-secondary">Nonaktif</span>
        <?php endif; ?>

      </div>

    </div>
  </div>

  <div class="col-lg-8 mb-4">
    <div class="card h-100">

      <div class="card-header pb-0">
        <h6>Edit Profil Admin</h6>
        <p class="text-sm mb-0">
          Perbarui nama dan username akun admin.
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

          </div>

          <div class="alert alert-info text-white">
            Untuk mengganti password, gunakan bagian ubah password di bawah.
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Profil
            </button>
          </div>

        </form>

      </div>

    </div>
  </div>

</div>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header pb-0">
        <h6>Ubah Password</h6>
        <p class="text-sm mb-0">
          Untuk keamanan, password lama harus diisi sebelum mengganti password baru.
        </p>
      </div>

      <div class="card-body">

        <form action="ubah-password.php" method="POST">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">Password Lama</label>
                <input 
                  type="password" 
                  name="password_lama"
                  class="form-control"
                  required
                >
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input 
                  type="password" 
                  name="password_baru"
                  class="form-control"
                  required
                >
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input 
                  type="password" 
                  name="konfirmasi_password"
                  class="form-control"
                  required
                >
              </div>
            </div>

          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn bg-gradient-warning mb-0">
              Ubah Password
            </button>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/scripts.php'; ?>