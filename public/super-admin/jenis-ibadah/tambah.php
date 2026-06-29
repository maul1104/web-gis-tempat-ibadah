<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Tambah Jenis Ibadah';
$active = 'jenis_ibadah';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama_jenis = input('nama_jenis');
    $agama = input('agama');

    if ($nama_jenis == '' || $agama == '') {
        set_flash('danger', 'Semua field wajib diisi.');
        redirect('tambah.php');
    }

    $nama_jenis = mysqli_real_escape_string($conn, $nama_jenis);
    $agama = mysqli_real_escape_string($conn, $agama);

    mysqli_query($conn, "
        INSERT INTO jenis_ibadah (nama_jenis, agama)
        VALUES ('$nama_jenis', '$agama')
    ");

    set_flash('success', 'Data jenis ibadah berhasil ditambahkan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header pb-0">
        <h6>Tambah Jenis Ibadah</h6>
      </div>

      <div class="card-body">

        <?php flash(); ?>

        <form method="POST">

        <?= csrf_field(); ?>

        <div class="row">

            <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Jenis Tempat Ibadah</label>

                <input 
                type="text" 
                name="nama_jenis"
                class="form-control"
                placeholder="Contoh: Masjid"
                required
                >
            </div>
            </div>

            <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Agama</label>

                <select name="agama" class="form-control" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
                </select>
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

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>