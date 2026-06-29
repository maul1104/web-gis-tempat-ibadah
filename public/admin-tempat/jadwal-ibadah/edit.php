<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Edit Jadwal Ibadah';
$active = 'jadwal';

$id_tempat = (int) user_tempat_id();
$id = get('id');

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query = mysqli_query($conn, "
    SELECT *
    FROM jadwal_ibadah
    WHERE id_jadwal = '$id'
    AND id_tempat = $id_tempat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data jadwal ibadah tidak ditemukan.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama_jadwal = input('nama_jadwal');
    $hari = input('hari');
    $tanggal = input('tanggal');
    $jam_mulai = input('jam_mulai');
    $jam_selesai = input('jam_selesai');
    $keterangan = input('keterangan');
    $status = input('status');

    if (empty($nama_jadwal) || empty($jam_mulai)) {
        set_flash('danger', 'Nama jadwal dan jam mulai wajib diisi.');
        redirect('edit.php?id=' . $id);
    }

    $id = (int) $id;
    $nama_jadwal = mysqli_real_escape_string($conn, $nama_jadwal);
    $hari = mysqli_real_escape_string($conn, $hari);
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    $jam_mulai = mysqli_real_escape_string($conn, $jam_mulai);
    $jam_selesai = mysqli_real_escape_string($conn, $jam_selesai);
    $keterangan = mysqli_real_escape_string($conn, $keterangan);
    $status = mysqli_real_escape_string($conn, $status);

    $tanggal_sql = !empty($tanggal) ? "'$tanggal'" : "NULL";

    $update = mysqli_query($conn, "
        UPDATE jadwal_ibadah
        SET
            nama_jadwal = '$nama_jadwal',
            hari = '$hari',
            tanggal = $tanggal_sql,
            jam_mulai = '$jam_mulai',
            jam_selesai = '$jam_selesai',
            keterangan = '$keterangan',
            status = '$status'
        WHERE id_jadwal = $id
        AND id_tempat = $id_tempat
    ");

    if ($update) {
        set_flash('success', 'Jadwal ibadah berhasil diperbarui.');
        redirect('index.php');
    }

    set_flash('danger', 'Jadwal ibadah gagal diperbarui.');
    redirect('edit.php?id=' . $id);
}
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">

      <div class="card-header pb-0">
        <h6>Edit Jadwal Ibadah</h6>
        <p class="text-sm mb-0">
          Perbarui jadwal ibadah untuk tempat ibadah yang Anda kelola.
        </p>
      </div>

      <div class="card-body">

        <form method="POST">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-8">
              <div class="mb-3">
                <label class="form-label">Nama Jadwal</label>
                <input
                  type="text"
                  name="nama_jadwal"
                  class="form-control"
                  value="<?= e($data['nama_jadwal']) ?>"
                  required>
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                  <option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : '' ?>>
                    Aktif
                  </option>
                  <option value="nonaktif" <?= $data['status'] === 'nonaktif' ? 'selected' : '' ?>>
                    Nonaktif
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Hari</label>
                <select name="hari" class="form-control">
                  <option value="">-- Pilih Hari --</option>

                  <?php
                  $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                  foreach ($hari_list as $hari_item) :
                  ?>
                    <option 
                      value="<?= e($hari_item) ?>"
                      <?= $data['hari'] === $hari_item ? 'selected' : '' ?>
                    >
                      <?= e($hari_item) ?>
                    </option>
                  <?php endforeach; ?>

                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Tanggal Khusus</label>
                <input
                  type="date"
                  name="tanggal"
                  class="form-control"
                  value="<?= e($data['tanggal']) ?>">
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Jam Mulai</label>
                <input
                  type="time"
                  name="jam_mulai"
                  class="form-control"
                  value="<?= e($data['jam_mulai']) ?>"
                  required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Jam Selesai</label>
                <input
                  type="time"
                  name="jam_selesai"
                  class="form-control"
                  value="<?= e($data['jam_selesai']) ?>">
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea
                  name="keterangan"
                  rows="5"
                  class="form-control"
                  placeholder="Masukkan keterangan jadwal ibadah"><?= e($data['keterangan']) ?></textarea>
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

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>