<?php
require_once __DIR__ . '/../../../../app/config/init.php';
require_once __DIR__ . '/../../../../app/middleware/role_super_admin.php';

$page_title = 'Detail Kelurahan / Kampung';
$active = 'kelurahan';

$id = get('id');

$query = mysqli_query($conn, "
    SELECT 
        kelurahan.*,
        distrik.nama_distrik
    FROM kelurahan
    JOIN distrik ON kelurahan.id_distrik = distrik.id_distrik
    WHERE kelurahan.id_kelurahan = '$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data kelurahan / kampung tidak ditemukan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/header.php'; ?>

<style>
  #map-detail-kelurahan {
    height: 500px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }
</style>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/navbar.php'; ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Informasi Kelurahan / Kampung</h6>
      </div>

      <div class="card-body">

        <p class="text-sm mb-1 text-muted">Nama Kelurahan / Kampung</p>
        <h6><?= e($data['nama_kelurahan']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Distrik</p>
        <h6><?= e($data['nama_distrik']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Status Polygon</p>

        <?php if (!empty($data['geojson'])) : ?>
          <span class="badge bg-gradient-success">Polygon Tersedia</span>
        <?php else : ?>
          <span class="badge bg-gradient-secondary">Polygon Belum Ada</span>
        <?php endif; ?>

        <hr>

        <p class="text-sm mb-1 text-muted">Dibuat Pada</p>
        <h6><?= e($data['created_at']) ?></h6>

        <p class="text-sm mb-1 text-muted mt-3">Terakhir Update</p>
        <h6><?= e($data['updated_at']) ?></h6>

        <div class="mt-4 d-flex gap-2">
          <a href="index.php" class="btn btn-light mb-0">
            Kembali
          </a>

          <a href="edit.php?id=<?= $data['id_kelurahan'] ?>" class="btn bg-gradient-warning mb-0">
            Edit
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-lg-8 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Polygon Area Kelurahan / Kampung</h6>
        <p class="text-sm mb-0">Area polygon yang sudah diinput akan tampil pada peta.</p>
      </div>

      <div class="card-body">
        <div id="map-detail-kelurahan"></div>
      </div>
    </div>
  </div>

</div>

<script>
  const map = L.map('map-detail-kelurahan').setView([-8.4932, 140.4018], 12);

  const hybrid = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
    {
      maxZoom: 20,
      attribution: 'Google Hybrid'
    }
  );

  hybrid.addTo(map);

  const geojsonData = <?= !empty($data['geojson']) ? $data['geojson'] : 'null' ?>;

  if (geojsonData) {
    const polygonLayer = L.geoJSON(geojsonData, {
      style: {
        color: '#17c1e8',
        weight: 3,
        fillColor: '#17c1e8',
        fillOpacity: 0.25
      }
    }).addTo(map);

    polygonLayer.bindPopup(`
      <strong><?= e($data['nama_kelurahan']) ?></strong><br>
      Distrik: <?= e($data['nama_distrik']) ?>
    `);

    map.fitBounds(polygonLayer.getBounds());
  } else {
    L.popup()
      .setLatLng([-8.4932, 140.4018])
      .setContent('Polygon kelurahan/kampung belum tersedia.')
      .openOn(map);
  }
</script>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/scripts.php'; ?>