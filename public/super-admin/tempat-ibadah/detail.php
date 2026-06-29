<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Detail Tempat Ibadah';
$active = 'tempat_ibadah';

$id = get('id');

$query = get_tempat_ibadah_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data tempat ibadah tidak ditemukan.');
    redirect('index.php');
}

$q_kelurahan = mysqli_query($conn, "
    SELECT geojson 
    FROM kelurahan 
    WHERE id_kelurahan = '{$data['id_kelurahan']}'
");

$data_kelurahan = mysqli_fetch_assoc($q_kelurahan);
$geojson_kelurahan = $data_kelurahan['geojson'] ?? null;
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>

<style>
  #map-detail-tempat {
    height: 500px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }

  .detail-foto {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<div class="row">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">

      <div class="card-header pb-0">
        <h6>Informasi Tempat Ibadah</h6>
      </div>

      <div class="card-body">

        <?php if (!empty($data['foto'])) : ?>
          <img 
            src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($data['foto']) ?>" 
            class="detail-foto mb-3"
            alt="Foto Tempat Ibadah"
          >
        <?php else : ?>
          <div class="bg-gradient-info detail-foto mb-3 d-flex align-items-center justify-content-center">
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

        <p class="text-sm mb-1 text-muted">Wilayah</p>
        <h6><?= e($data['nama_distrik'] ?? '-') ?></h6>
        <p class="text-sm text-secondary mb-0">
          <?= e($data['nama_kelurahan'] ?? '-') ?>
        </p>

        <hr>

        <p class="text-sm mb-1 text-muted">Alamat</p>
        <p class="text-sm"><?= e($data['alamat'] ?? '-') ?></p>

        <hr>

        <p class="text-sm mb-1 text-muted">Koordinat</p>
        <p class="text-sm mb-0">
          Latitude: <?= e($data['latitude']) ?><br>
          Longitude: <?= e($data['longitude']) ?>
        </p>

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

          <a href="edit.php?id=<?= $data['id_tempat'] ?>" class="btn bg-gradient-warning mb-0">
            Edit
          </a>
        </div>

      </div>

    </div>
  </div>

  <div class="col-lg-8 mb-4">

    <div class="card mb-4">
      <div class="card-header pb-0">
        <h6>Peta Lokasi Tempat Ibadah</h6>
        <p class="text-sm mb-0">
          Marker menunjukkan titik lokasi tempat ibadah.
        </p>
      </div>

      <div class="card-body">
        <div id="map-detail-tempat"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header pb-0">
        <h6>Deskripsi</h6>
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

  const map = L.map('map-detail-tempat').setView([lat, lng], 16);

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
  }

  L.marker([lat, lng])
    .addTo(map)
    .bindPopup(`
      <strong><?= e($data['nama_tempat']) ?></strong><br>
      <?= e($data['nama_jenis'] ?? '-') ?><br>
      <?= e($data['alamat'] ?? '-') ?>
    `)
    .openPopup();
</script>

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>