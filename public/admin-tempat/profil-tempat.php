<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/role_admin_tempat.php';

$page_title = 'Profil Tempat Ibadah';
$active = 'profil';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query = get_tempat_ibadah_by_id($id_tempat);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data tempat ibadah tidak ditemukan.');
    redirect(BASE_URL . '/auth/logout.php');
}

$q_kelurahan = mysqli_query($conn, "
    SELECT geojson 
    FROM kelurahan 
    WHERE id_kelurahan = '{$data['id_kelurahan']}'
");

$data_kelurahan = mysqli_fetch_assoc($q_kelurahan);
$geojson_kelurahan = $data_kelurahan['geojson'] ?? null;
?>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/header.php'; ?>

<style>
  #map-profil-tempat {
    height: 450px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }

  .foto-profil-tempat {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">

      <div class="card-header pb-0">
        <h6>Profil Tempat Ibadah</h6>
      </div>

      <div class="card-body">

        <?php if (!empty($data['foto'])) : ?>
          <img 
            src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($data['foto']) ?>" 
            class="foto-profil-tempat mb-3"
            alt="Foto Tempat Ibadah"
          >
        <?php else : ?>
          <div class="bg-gradient-info foto-profil-tempat mb-3 d-flex align-items-center justify-content-center">
            <i class="ni ni-shop text-white" style="font-size: 60px;"></i>
          </div>
        <?php endif; ?>

        <p class="text-sm mb-1 text-muted">Nama Tempat Ibadah</p>
        <h6><?= e($data['nama_tempat']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Jenis / Agama</p>
        <h6>
          <?= e($data['nama_jenis'] ?? '-') ?>
          <span class="badge bg-gradient-info ms-1">
            <?= e($data['agama'] ?? '-') ?>
          </span>
        </h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Status</p>
        <?php if ($data['status'] === 'aktif') : ?>
          <span class="badge bg-gradient-success">Aktif</span>
        <?php else : ?>
          <span class="badge bg-gradient-secondary">Nonaktif</span>
        <?php endif; ?>

        <div class="mt-4">
          <a href="edit-profil.php" class="btn bg-gradient-info w-100 mb-0">
            Edit Foto & Deskripsi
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

        <div class="row mb-3">

          <div class="col-md-6">
            <p class="text-sm mb-1 text-muted">Distrik</p>
            <h6><?= e($data['nama_distrik'] ?? '-') ?></h6>
          </div>

          <div class="col-md-6">
            <p class="text-sm mb-1 text-muted">Kelurahan / Kampung</p>
            <h6><?= e($data['nama_kelurahan'] ?? '-') ?></h6>
          </div>

          <div class="col-md-12 mt-3">
            <p class="text-sm mb-1 text-muted">Alamat</p>
            <p class="text-sm mb-0"><?= e($data['alamat'] ?? '-') ?></p>
          </div>

          <div class="col-md-6 mt-3">
            <p class="text-sm mb-1 text-muted">Latitude</p>
            <h6><?= e($data['latitude']) ?></h6>
          </div>

          <div class="col-md-6 mt-3">
            <p class="text-sm mb-1 text-muted">Longitude</p>
            <h6><?= e($data['longitude']) ?></h6>
          </div>

        </div>

        <div id="map-profil-tempat"></div>

      </div>
    </div>

    <div class="card">
      <div class="card-header pb-0">
        <h6>Deskripsi Tempat Ibadah</h6>
      </div>

      <div class="card-body">
        <p class="text-sm mb-0">
          <?= nl2br(e($data['deskripsi'] ?? '-')) ?>
        </p>
      </div>
    </div>

  </div>

</div>

<script>
  const lat = <?= !empty($data['latitude']) ? $data['latitude'] : '-8.4932' ?>;
  const lng = <?= !empty($data['longitude']) ? $data['longitude'] : '140.4018' ?>;

  const map = L.map('map-profil-tempat').setView([lat, lng], 16);

  const hybrid = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
    {
      maxZoom: 20,
      attribution: 'Google Hybrid'
    }
  );

  hybrid.addTo(map);

  const kelurahanGeojson = <?= !empty($geojson_kelurahan) ? $geojson_kelurahan : 'null' ?>;

  if (kelurahanGeojson) {
    const kelurahanLayer = L.geoJSON(kelurahanGeojson, {
      style: {
        color: '#17c1e8',
        weight: 3,
        fillColor: '#17c1e8',
        fillOpacity: 0.15
      }
    }).addTo(map);

    map.fitBounds(kelurahanLayer.getBounds());
  }

  L.marker([lat, lng])
    .addTo(map)
    .bindPopup(`
      <strong><?= e($data['nama_tempat']) ?></strong><br>
      <?= e($data['alamat'] ?? '-') ?>
    `)
    .openPopup();
</script>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/scripts.php'; ?>