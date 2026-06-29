<?php
require_once __DIR__ . '/../../../../app/config/init.php';
require_once __DIR__ . '/../../../../app/middleware/role_super_admin.php';

$page_title = 'Tambah Distrik';
$active = 'distrik';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama_distrik = input('nama_distrik');
    $geojson_manual = $_POST['geojson'] ?? '';
    $geojson_final = null;

    if ($nama_distrik == '') {
        set_flash('danger', 'Nama distrik wajib diisi.');
        redirect('tambah.php');
    }

    if (!empty($_FILES['file_geojson']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file_geojson']['name'], PATHINFO_EXTENSION));

        if ($ext !== 'geojson' && $ext !== 'json') {
            set_flash('danger', 'File harus berformat .geojson atau .json.');
            redirect('tambah.php');
        }

        $content = file_get_contents($_FILES['file_geojson']['tmp_name']);
        $decoded = json_decode($content, true);

        if (!$decoded) {
            set_flash('danger', 'Isi file GeoJSON tidak valid.');
            redirect('tambah.php');
        }

        $geojson_final = json_encode($decoded);
    } else {
        if (!empty($geojson_manual)) {
            $decoded = json_decode($geojson_manual, true);

            if (!$decoded) {
                set_flash('danger', 'Polygon manual tidak valid.');
                redirect('tambah.php');
            }

            $geojson_final = json_encode($decoded);
        }
    }

    $nama_distrik = mysqli_real_escape_string($conn, $nama_distrik);
    $geojson_final = mysqli_real_escape_string($conn, $geojson_final);

    mysqli_query($conn, "
        INSERT INTO distrik (nama_distrik, geojson)
        VALUES ('$nama_distrik', '$geojson_final')
    ");

    set_flash('success', 'Data distrik berhasil ditambahkan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css">

<style>
  #map-distrik {
    height: 500px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }
</style>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header pb-0">
        <h6>Tambah Distrik</h6>
        <p class="text-sm mb-0">
          Isi nama distrik, lalu gambar polygon manual atau upload file GeoJSON.
        </p>
      </div>

      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Nama Distrik</label>
                <input 
                  type="text" 
                  name="nama_distrik" 
                  class="form-control" 
                  placeholder="Contoh: Merauke"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Upload GeoJSON</label>
                <input 
                  type="file" 
                  name="file_geojson" 
                  class="form-control"
                  accept=".geojson,.json"
                >
                <small class="text-muted">
                  Kosongkan jika ingin menggambar polygon manual.
                </small>
              </div>
            </div>

          </div>

          <div class="mb-3">
            <label class="form-label">Gambar Polygon Distrik</label>
            <div id="map-distrik"></div>
          </div>

          <input type="hidden" name="geojson" id="geojson">

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-light mb-0">Kembali</a>
            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Distrik
            </button>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/scripts.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>

<script>
  const map = L.map('map-distrik').setView([-8.4932, 140.4018], 11);

  const hybrid = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
    {
      maxZoom: 20,
      attribution: 'Google Hybrid'
    }
  );

  hybrid.addTo(map);

  const drawnItems = new L.FeatureGroup();
  map.addLayer(drawnItems);

  const drawControl = new L.Control.Draw({
    draw: {
      polygon: true,
      rectangle: false,
      circle: false,
      marker: false,
      circlemarker: false,
      polyline: false
    },
    edit: {
      featureGroup: drawnItems
    }
  });

  map.addControl(drawControl);

  map.on(L.Draw.Event.CREATED, function (event) {
    drawnItems.clearLayers();

    const layer = event.layer;
    drawnItems.addLayer(layer);

    const geojson = layer.toGeoJSON();

    document.getElementById('geojson').value = JSON.stringify(geojson);
  });

  map.on(L.Draw.Event.EDITED, function () {
    drawnItems.eachLayer(function(layer) {
      document.getElementById('geojson').value = JSON.stringify(layer.toGeoJSON());
    });
  });

  map.on(L.Draw.Event.DELETED, function () {
    document.getElementById('geojson').value = '';
  });
</script>

