<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Edit Jenis Ibadah';
$active = 'jenis_ibadah';

$id = get('id');

$query = get_jenis_ibadah_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data tidak ditemukan.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama_jenis = input('nama_jenis');
    $agama = input('agama');

    if ($nama_jenis == '' || $agama == '') {
        set_flash('danger', 'Semua field wajib diisi.');
        redirect('edit.php?id=' . $id);
    }

    $nama_jenis = mysqli_real_escape_string($conn, $nama_jenis);
    $agama = mysqli_real_escape_string($conn, $agama);

    mysqli_query($conn, "
        UPDATE jenis_ibadah 
        SET nama_jenis = '$nama_jenis',
            agama = '$agama'
        WHERE id_jenis = '$id'
    ");

    set_flash('success', 'Data jenis ibadah berhasil diperbarui.');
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
        <h6>Edit Jenis Ibadah</h6>
        <p class="text-sm mb-0">Perbarui data jenis tempat ibadah.</p>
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
                  value="<?= e($data['nama_jenis']) ?>"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Agama</label>

                <select name="agama" class="form-control" required>
                  <option value="">-- Pilih Agama --</option>

                  <?php
                  $agama_list = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
                  foreach ($agama_list as $agama) :
                  ?>

                    <option 
                      value="<?= e($agama) ?>"
                      <?= $data['agama'] == $agama ? 'selected' : '' ?>
                    >
                      <?= e($agama) ?>
                    </option>

                  <?php endforeach; ?>
                </select>
              </div>
            </div>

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

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>