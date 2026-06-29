<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Detail Jadwal Ibadah';
$active = 'jadwal';

$id = get('id');

$query = mysqli_query($conn, "
    SELECT 
        jadwal_ibadah.*,
        tempat_ibadah.nama_tempat,
        tempat_ibadah.alamat,
        tempat_ibadah.latitude,
        tempat_ibadah.longitude
    FROM jadwal_ibadah
    JOIN tempat_ibadah 
        ON jadwal_ibadah.id_tempat = tempat_ibadah.id_tempat
    WHERE jadwal_ibadah.id_jadwal = '$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data jadwal ibadah tidak ditemukan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>

<style>
  #map-jadwal {
    height: 450px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">

      <div class="card-header pb-0">
        <h6>Detail Jadwal</h6>
      </div>

      <div class="card-body">

        <p class="text-sm mb-1 text-muted">Nama Jadwal</p>
        <h6><?= e($data['nama_jadwal']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Tempat Ibadah</p>
        <h6><?= e($data['nama_tempat']) ?></h6>

        <p class="text-sm text-secondary mb-0">
          <?= e($data['alamat'] ?? '-') ?>
        </p>

        <hr>

        <p class="text-sm mb-1 text-muted">Hari</p>
        <h6><?= e($data['hari'] ?? '-') ?></h6>

        <p class="text-sm mb-1 text-muted mt-3">Tanggal Khusus</p>
        <h6><?= e($data['tanggal'] ?? '-') ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Jam</p>
        <h6>
          <?= e($data['jam_mulai']) ?>
          <?php if (!empty($data['jam_selesai'])) : ?>
            - <?= e($data['jam_selesai']) ?>
          <?php endif; ?>
        </h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Status</p>
        <?php if ($data['status'] === 'aktif') : ?>
          <span class="badge bg-gradient-success">Aktif</span>
        <?php else : ?>
          <span class="badge bg-gradient-secondary">Nonaktif</span>
        <?php endif; ?>

        <div class="mt-4 d-flex gap-2">
          <a href="index.php" class="btn btn-light mb-0">
            Kembali
          </a>

          <a 
            href="hapus.php?id=<?= $data['id_jadwal'] ?>" 
            class="btn bg-gradient-danger mb-0"
            onclick="return confirm('Yakin ingin menghapus jadwal ini?')"
          >
            Hapus
          </a>
        </div>

      </div>

    </div>
  </div>

  <div class="col-lg-8 mb-4">

    <div class="card mb-4">
      <div class="card-header pb-0">
        <h6>Lokasi Tempat Ibadah</h6>
      </div>

      <div class="card-body">
        <div id="map-jadwal"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header pb-0">
        <h6>Keterangan</h6>
      </div>

      <div class="card-body">
        <p class="text-sm mb-0">
          <?= nl2br(e($data['keterangan'] ?? '-')) ?>
        </p>
      </div>
    </div>

  </div>

</div>

<script>
  const lat = <?= !empty($data['latitude']) ? $data['latitude'] : '-8.4932' ?>;
  const lng = <?= !empty($data['longitude']) ? $data['longitude'] : '140.4018' ?>;

  const map = L.map('map-jadwal').setView([lat, lng], 16);

  const hybrid = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
    {
      maxZoom: 20,
      attribution: 'Google Hybrid'
    }
  );

  hybrid.addTo(map);

  L.marker([lat, lng])
    .addTo(map)
    .bindPopup(`
      <strong><?= e($data['nama_tempat']) ?></strong><br>
      Jadwal: <?= e($data['nama_jadwal']) ?><br>
      Jam: <?= e($data['jam_mulai']) ?>
    `)
    .openPopup();
</script>

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>