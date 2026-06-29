<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Data Distrik';
$active = 'distrik';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama_distrik = input('nama_distrik');

    if ($nama_distrik == '') {
        set_flash('danger', 'Nama distrik wajib diisi.');
        redirect('distrik.php');
    }

    $nama_distrik = mysqli_real_escape_string($conn, $nama_distrik);

    mysqli_query($conn, "
        INSERT INTO distrik (nama_distrik)
        VALUES ('$nama_distrik')
    ");

    set_flash('success', 'Data distrik berhasil ditambahkan.');
    redirect('distrik.php');
}

$data_distrik = get_all_distrik();
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<?php flash(); ?>

<div class="row">

  <div class="col-12 mb-4">
    <div class="card">

      <div class="card-header pb-0">
        <h6>Tambah Distrik</h6>
        <p class="text-sm mb-0">Input data distrik di Kota Merauke.</p>
      </div>

      <div class="card-body">
        <form method="POST">
          <?= csrf_field(); ?>

          <div class="row">
            <div class="col-md-8">
              <label class="form-label">Nama Distrik</label>
              <input 
                type="text" 
                name="nama_distrik" 
                class="form-control"
                placeholder="Contoh: Merauke"
                required
              >
            </div>

            <div class="col-md-4 d-flex align-items-end">
              <button type="submit" class="btn bg-gradient-info mb-0 w-100">
                Simpan Data
              </button>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>

  <div class="col-12">
    <div class="card">

      <div class="card-header pb-0">
        <h6>Data Distrik</h6>
        <p class="text-sm mb-0">Kelola daftar distrik.</p>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">

          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th>Nama Distrik</th>
                <th width="15%" class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              <?php if (mysqli_num_rows($data_distrik) > 0) : ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data_distrik)) : ?>
                  <tr>
                    <td><?= $no++ ?></td>

                    <td>
                      <p class="text-sm font-weight-bold mb-0">
                        <?= e($row['nama_distrik']) ?>
                      </p>
                    </td>

                    <td class="text-center">
                      <a 
                        href="edit-distrik.php?id=<?= $row['id_distrik'] ?>" 
                        class="btn btn-warning btn-sm mb-0"
                      >
                        Edit
                      </a>

                      <a 
                        href="hapus-distrik.php?id=<?= $row['id_distrik'] ?>" 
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
                  <td colspan="3" class="text-center text-muted py-4">
                    Data distrik belum tersedia.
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