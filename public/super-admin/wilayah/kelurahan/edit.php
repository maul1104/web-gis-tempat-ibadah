<?php
require_once __DIR__ . '/../../../../app/config/init.php';
require_once __DIR__ . '/../../../../app/middleware/role_super_admin.php';

$page_title = 'Edit Kelurahan / Kampung';
$active = 'kelurahan';

$id = get('id');

$query = mysqli_query($conn, "SELECT * FROM kelurahan WHERE id_kelurahan = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data kelurahan / kampung tidak ditemukan.');
    redirect('index.php');
}

$data_distrik = get_all_distrik();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $id_distrik = input('id_distrik');
    $nama_kelurahan = input('nama_kelurahan');
    $geojson_manual = $_POST['geojson'] ?? '';
    $geojson_final = $data['geojson'];

    if ($id_distrik == '' || $nama_kelurahan == '') {
        set_flash('danger', 'Distrik dan nama kelurahan wajib diisi.');
        redirect('edit.php?id=' . $id);
    }

    if (!empty($_FILES['file_geojson']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file_geojson']['name'], PATHINFO_EXTENSION));

        if ($ext !== 'geojson' && $ext !== 'json') {
            set_flash('danger', 'File harus berformat .geojson atau .json.');
            redirect('edit.php?id=' . $id);
        }

        $content = file_get_contents($_FILES['file_geojson']['tmp_name']);
        $decoded = json_decode($content, true);

        if (!$decoded) {
            set_flash('danger', 'Isi file GeoJSON tidak valid.');
            redirect('edit.php?id=' . $id);
        }

        $geojson_final = json_encode($decoded);
    } elseif (!empty($geojson_manual)) {
        $decoded = json_decode($geojson_manual, true);

        if (!$decoded) {
            set_flash('danger', 'Polygon manual tidak valid.');
            redirect('edit.php?id=' . $id);
        }

        $geojson_final = json_encode($decoded);
    }

    $id = (int) $id;
    $id_distrik = (int) $id_distrik;
    $nama_kelurahan = mysqli_real_escape_string($conn, $nama_kelurahan);
    $geojson_final = mysqli_real_escape_string($conn, $geojson_final);

    mysqli_query($conn, "
        UPDATE kelurahan 
        SET id_distrik = $id_distrik,
            nama_kelurahan = '$nama_kelurahan',
            geojson = '$geojson_final'
        WHERE id_kelurahan = $id
    ");

    set_flash('success', 'Data kelurahan / kampung berhasil diperbarui.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../../layouts/super-admin/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css">

<style>
  #map-kelurahan {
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
        <h6>Edit Kelurahan / Kampung</h6>
        <p class="text-sm mb-0">
          Perbarui data kelurahan/kampung, gambar ulang polygon, atau upload GeoJSON baru.
        </p>
      </div>

      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Distrik</label>

                <select name="id_distrik" class="form-control" required>
                  <option value="">-- Pilih Distrik --</option>

                  <?php while ($distrik = mysqli_fetch_assoc($data_distrik)) : ?>
                    <option 
                      value="<?= $distrik['id_distrik'] ?>"
                      <?= $data['id_distrik'] == $distrik['id_distrik'] ? 'selected' : '' ?>
                    >
                      <?= e($distrik['nama_distrik']) ?>
                    </option>
                  <?php endwhile; ?>

                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Nama Kelurahan / Kampung</label>

                <input 
                  type="text" 
                  name="nama_kelurahan" 
                  class="form-control"
                  value="<?= e($data['nama_kelurahan']) ?>"
                  required
                >
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Upload GeoJSON Baru</label>

                <input 
                  type="file" 
                  name="file_geojson" 
                  class="form-control"
                  accept=".geojson,.json"
                >

                <small class="text-muted">
                  Kosongkan jika tidak ingin mengganti dari file.
                </small>
              </div>
            </div>

          </div>

          <div class="mb-3">
            <label class="form-label">Polygon Kelurahan / Kampung</label>
            <div id="map-kelurahan"></div>
          </div>

          <input 
            type="hidden" 
            name="geojson" 
            id="geojson"
            value='<?= e($data['geojson']) ?>'
          >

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

<script src="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>

<script>
  const map = L.map('map-kelurahan').setView([-8.4932, 140.4018], 12);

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

  const existingGeojson = <?= !empty($data['geojson']) ? $data['geojson'] : 'null' ?>;

  if (existingGeojson) {
    const layer = L.geoJSON(existingGeojson, {
      style: {
        color: '#17c1e8',
        weight: 3,
        fillOpacity: 0.25
      }
    });

    layer.eachLayer(function(l) {
      drawnItems.addLayer(l);
    });

    map.fitBounds(layer.getBounds());
  }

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

    document.getElementById('geojson').value = JSON.stringify(layer.toGeoJSON());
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

<?php require_once __DIR__ . '/../../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../../layouts/super-admin/scripts.php'; ?>