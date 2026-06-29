<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'Peta GIS';

$data_distrik = [];
$q_distrik = mysqli_query($conn, "
    SELECT id_distrik, nama_distrik, geojson
    FROM distrik
    WHERE geojson IS NOT NULL
    AND geojson != ''
");

while ($row = mysqli_fetch_assoc($q_distrik)) {
    $data_distrik[] = $row;
}

$data_kelurahan = [];
$q_kelurahan = mysqli_query($conn, "
    SELECT 
        kelurahan.id_kelurahan,
        kelurahan.nama_kelurahan,
        kelurahan.geojson,
        distrik.nama_distrik
    FROM kelurahan
    JOIN distrik ON kelurahan.id_distrik = distrik.id_distrik
    WHERE kelurahan.geojson IS NOT NULL
    AND kelurahan.geojson != ''
");

while ($row = mysqli_fetch_assoc($q_kelurahan)) {
    $data_kelurahan[] = $row;
}

$data_tempat = [];
$q_tempat = get_tempat_ibadah_aktif();

while ($row = mysqli_fetch_assoc($q_tempat)) {
    $data_tempat[] = $row;
}

$data_jenis = get_all_jenis_ibadah();
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
  #map-public {
    height: 650px;
    width: 100%;
    border-radius: 18px;
    z-index: 1;
  }

  .map-card {
    background: var(--bg2);
    border: 1px solid var(--bd);
    border-radius: 22px;
    padding: 18px;
  }

  .leaflet-control-layers {
    border-radius: 12px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,.18) !important;
  }

  .marker-islam,
  .marker-kristen,
  .marker-katolik,
  .marker-hindu,
  .marker-buddha,
  .marker-konghucu,
  .marker-default {
    font-size: 28px;
    text-shadow: 0 2px 4px rgba(0,0,0,.45);
  }

  .marker-islam { color: #16a34a; }
  .marker-kristen { color: #2563eb; }
  .marker-katolik { color: #1d4ed8; }
  .marker-hindu { color: #ea580c; }
  .marker-buddha { color: #ca8a04; }
  .marker-konghucu { color: #9333ea; }
  .marker-default { color: #6b7280; }

  .legend-box {
    background: #ffffff;
    padding: 12px 14px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,.18);
    font-size: 13px;
    line-height: 1.4;
    min-width: 155px;
    color: #344767;
  }

  .legend-title {
    font-weight: 700;
    margin-bottom: 8px;
    display: block;
  }

  .legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 7px;
  }

  .legend-item:last-child {
    margin-bottom: 0;
  }

  .legend-item i {
    width: 22px;
    font-size: 18px;
    text-align: center;
    text-shadow: none;
  }

  .filter-card {
    background: var(--bg3);
    border: 1px solid var(--bd);
    border-radius: 18px;
    padding: 18px;
    margin-bottom: 18px;
  }

  .leaflet-popup-content-wrapper {
  border-radius: 18px;
  padding: 0;
  overflow: hidden;
}

.leaflet-popup-content {
  margin: 0;
  width: 270px !important;
}

.popup-tempat {
  background: #ffffff;
  color: #344767;
  font-family: 'Space Grotesk', sans-serif;
}

.popup-header {
  display: flex;
  gap: 12px;
  align-items: center;
  padding: 14px;
  background: linear-gradient(135deg, #8b5cf6, #3b82f6);
  color: #ffffff;
}

.popup-icon {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: rgba(255,255,255,.18);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.popup-icon i {
  font-size: 20px;
}

.popup-header h6 {
  color: #ffffff;
  font-size: 14px;
  margin: 0 0 4px;
  font-weight: 700;
}

.popup-header span {
  font-size: 12px;
  opacity: .9;
}

.popup-body {
  padding: 14px;
}

.popup-info {
  display: flex;
  gap: 9px;
  align-items: flex-start;
  font-size: 12px;
  margin-bottom: 9px;
  color: #67748e;
}

.popup-info:last-child {
  margin-bottom: 0;
}

.popup-info i {
  width: 15px;
  color: #8b5cf6;
  margin-top: 2px;
}

.popup-actions {
  display: flex;
  gap: 8px;
  padding: 0 14px 14px;
}

.popup-actions a {
  flex: 1;
  text-align: center;
  padding: 9px 10px;
  border-radius: 10px;
  font-size: 12px;
  font-weight: 700;
  text-decoration: none;
}

.popup-btn-primary {
  background: linear-gradient(135deg, #8b5cf6, #3b82f6);
  color: #ffffff !important;
}

.popup-btn-secondary {
  background: #f1f5f9;
  color: #344767 !important;
}
</style>

<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section class="sp" style="padding-top:140px;">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">Peta GIS</span>
      <h2 class="stitle">
        Peta Persebaran <span class="gt">Tempat Ibadah</span>
      </h2>
      <p class="ssub mx-auto">
        Menampilkan polygon distrik, polygon kelurahan/kampung, dan marker lokasi tempat ibadah di Kota Merauke.
      </p>
    </div>

    <div class="filter-card rv">
      <div class="row g-3 align-items-end">

        <div class="col-md-4">
          <label class="form-label">Filter Agama</label>
          <select id="filterAgama" class="form-control">
            <option value="">Semua Agama</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Buddha">Buddha</option>
            <option value="Konghucu">Konghucu</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Filter Jenis Tempat Ibadah</label>
          <select id="filterJenis" class="form-control">
            <option value="">Semua Jenis</option>
            <?php while ($jenis = mysqli_fetch_assoc($data_jenis)) : ?>
              <option value="<?= e($jenis['nama_jenis']) ?>">
                <?= e($jenis['nama_jenis']) ?> - <?= e($jenis['agama']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-4">
          <button type="button" id="resetFilter" class="bgrd btn w-100 py-2">
            Reset Filter
          </button>
        </div>

      </div>
    </div>

    <div class="map-card rv">
      <div id="map-public"></div>
    </div>

  </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
  const distrikData = <?= json_encode($data_distrik) ?>;
  const kelurahanData = <?= json_encode($data_kelurahan) ?>;
  const tempatData = <?= json_encode($data_tempat) ?>;

  const map = L.map('map-public').setView([-8.4932, 140.4018], 12);

  const hybrid = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
    {
      maxZoom: 20,
      attribution: 'Google Hybrid'
    }
  );

  hybrid.addTo(map);

  const distrikLayer = L.layerGroup();
  const kelurahanLayer = L.layerGroup();
  let markerLayer = L.layerGroup();

  distrikData.forEach(item => {
    if (!item.geojson) return;

    try {
      const geojson = JSON.parse(item.geojson);

      const layer = L.geoJSON(geojson, {
        style: {
          color: '#344767',
          weight: 3,
          fillColor: '#344767',
          fillOpacity: 0.08
        }
      });

      layer.bindPopup(`
        <strong>Distrik ${item.nama_distrik}</strong>
      `);

      distrikLayer.addLayer(layer);
    } catch (e) {
      console.log('GeoJSON distrik tidak valid:', item.nama_distrik);
    }
  });

  kelurahanData.forEach(item => {
    if (!item.geojson) return;

    try {
      const geojson = JSON.parse(item.geojson);

      const layer = L.geoJSON(geojson, {
        style: {
          color: '#17c1e8',
          weight: 2,
          fillColor: '#17c1e8',
          fillOpacity: 0.15
        }
      });

      layer.bindPopup(`
        <strong>${item.nama_kelurahan}</strong><br>
        Distrik: ${item.nama_distrik}
      `);

      kelurahanLayer.addLayer(layer);
    } catch (e) {
      console.log('GeoJSON kelurahan tidak valid:', item.nama_kelurahan);
    }
  });

  function getIconByAgama(agama) {
    let iconClass = 'marker-default';
    let iconName = 'fa-location-dot';

    switch (agama) {
      case 'Islam':
        iconClass = 'marker-islam';
        iconName = 'fa-mosque';
        break;

      case 'Kristen':
        iconClass = 'marker-kristen';
        iconName = 'fa-church';
        break;

      case 'Katolik':
        iconClass = 'marker-katolik';
        iconName = 'fa-church';
        break;

      case 'Hindu':
        iconClass = 'marker-hindu';
        iconName = 'fa-om';
        break;

      case 'Buddha':
        iconClass = 'marker-buddha';
        iconName = 'fa-dharmachakra';
        break;

      case 'Konghucu':
        iconClass = 'marker-konghucu';
        iconName = 'fa-yin-yang';
        break;
    }

    return L.divIcon({
      html: `<i class="fa-solid ${iconName} ${iconClass}"></i>`,
      className: '',
      iconSize: [30, 30],
      iconAnchor: [15, 30],
      popupAnchor: [0, -25]
    });
  }

  function renderMarker() {
    markerLayer.clearLayers();

    const agamaFilter = document.getElementById('filterAgama').value;
    const jenisFilter = document.getElementById('filterJenis').value;

    tempatData.forEach(item => {
      if (!item.latitude || !item.longitude) return;

      if (agamaFilter && item.agama !== agamaFilter) return;
      if (jenisFilter && item.nama_jenis !== jenisFilter) return;

      const marker = L.marker(
        [item.latitude, item.longitude],
        {
          icon: getIconByAgama(item.agama)
        }
      ).bindPopup(`
          <div class="popup-tempat">

            <div class="popup-header">
              <div class="popup-icon">
                <i class="fa-solid fa-place-of-worship"></i>
              </div>

              <div>
                <h6>${item.nama_tempat}</h6>
                <span>${item.nama_jenis ?? '-'} - ${item.agama ?? '-'}</span>
              </div>
            </div>

            <div class="popup-body">

              <div class="popup-info">
                <i class="fa-solid fa-location-dot"></i>
                <span>${item.nama_distrik ?? '-'}, ${item.nama_kelurahan ?? '-'}</span>
              </div>

              <div class="popup-info">
                <i class="fa-solid fa-map-pin"></i>
                <span>${item.latitude}, ${item.longitude}</span>
              </div>

            </div>

            <div class="popup-actions">
              <a href="<?= BASE_URL ?>/detail-tempat.php?id=${item.id_tempat}" class="popup-btn-primary">
                Detail
              </a>

              <a 
                href="https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}" 
                target="_blank" 
                class="popup-btn-secondary"
              >
                Rute
              </a>
            </div>

          </div>
        `);

      markerLayer.addLayer(marker);
    });
  }

  distrikLayer.addTo(map);
  kelurahanLayer.addTo(map);
  markerLayer.addTo(map);

  renderMarker();

  const overlayMaps = {
    "Polygon Distrik": distrikLayer,
    "Polygon Kelurahan": kelurahanLayer,
    "Marker Tempat Ibadah": markerLayer
  };

  L.control.layers(null, overlayMaps, {
    collapsed: false
  }).addTo(map);

  const legend = L.control({
    position: 'bottomright'
  });

  legend.onAdd = function () {
    const div = L.DomUtil.create('div', 'legend-box');

    div.innerHTML = `
      <span class="legend-title">Legenda Marker</span>

      <div class="legend-item">
        <i class="fa-solid fa-mosque marker-islam"></i>
        <span>Islam</span>
      </div>

      <div class="legend-item">
        <i class="fa-solid fa-church marker-kristen"></i>
        <span>Kristen</span>
      </div>

      <div class="legend-item">
        <i class="fa-solid fa-church marker-katolik"></i>
        <span>Katolik</span>
      </div>

      <div class="legend-item">
        <i class="fa-solid fa-om marker-hindu"></i>
        <span>Hindu</span>
      </div>

      <div class="legend-item">
        <i class="fa-solid fa-dharmachakra marker-buddha"></i>
        <span>Buddha</span>
      </div>

      <div class="legend-item">
        <i class="fa-solid fa-yin-yang marker-konghucu"></i>
        <span>Konghucu</span>
      </div>
    `;

    return div;
  };

  legend.addTo(map);

  document.getElementById('filterAgama').addEventListener('change', renderMarker);
  document.getElementById('filterJenis').addEventListener('change', renderMarker);

  document.getElementById('resetFilter').addEventListener('click', function () {
    document.getElementById('filterAgama').value = '';
    document.getElementById('filterJenis').value = '';
    renderMarker();
  });

  const allBounds = [];

  distrikLayer.eachLayer(layer => {
    if (layer.getBounds) {
      allBounds.push(layer.getBounds());
    }
  });

  kelurahanLayer.eachLayer(layer => {
    if (layer.getBounds) {
      allBounds.push(layer.getBounds());
    }
  });

  markerLayer.eachLayer(marker => {
    allBounds.push(L.latLngBounds([marker.getLatLng()]));
  });

  if (allBounds.length > 0) {
    let bounds = allBounds[0];

    allBounds.forEach(b => {
      bounds.extend(b);
    });

    map.fitBounds(bounds, {
      padding: [30, 30]
    });
  }
</script>

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>