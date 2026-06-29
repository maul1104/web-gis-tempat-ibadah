<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Peta Persebaran';
$active = 'peta';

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
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>

<style>
  #map-persebaran {
    height: 650px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }

  .map-wrapper {
    position: relative;
  }

  .leaflet-control-layers {
    margin-top: 70px !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,.15) !important;
  }

  .marker-islam,
  .marker-kristen,
  .marker-katolik,
  .marker-hindu,
  .marker-buddha,
  .marker-konghucu,
  .marker-default {
    font-size: 28px;
    text-shadow: 0 2px 4px rgba(0,0,0,.4);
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
  }

  .legend-title {
    font-weight: 700;
    margin-bottom: 8px;
    display: block;
    color: #344767;
  }

  .legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 7px;
    color: #344767;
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
</style>

<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<div class="row">
  <div class="col-12">

    <div class="card">

      <div class="card-header pb-0">
        <h6>Peta Persebaran Tempat Ibadah</h6>
        <p class="text-sm mb-0">
          Menampilkan polygon distrik, polygon kelurahan/kampung, dan marker tempat ibadah.
        </p>
      </div>

      <div class="card-body">

        <div class="map-wrapper">

          <div id="map-persebaran"></div>
        </div>

      </div>

    </div>

  </div>
</div>

<script>
  const distrikData = <?= json_encode($data_distrik) ?>;
  const kelurahanData = <?= json_encode($data_kelurahan) ?>;
  const tempatData = <?= json_encode($data_tempat) ?>;

  const map = L.map('map-persebaran').setView([-8.4932, 140.4018], 12);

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
  const markerLayer = L.layerGroup();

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

  function getIconByAgama(agama){

    let iconClass = 'marker-default';
    let iconName = 'fa-location-dot';

    switch(agama){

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
        html: `
            <i class="fa-solid ${iconName} ${iconClass}"></i>
        `,
        className: '',
        iconSize: [30,30],
        iconAnchor: [15,30],
        popupAnchor: [0,-25]
    });
}

  tempatData.forEach(item => {
    if (!item.latitude || !item.longitude) return;

    const marker = L.marker(
    [item.latitude, item.longitude],
    {
        icon: getIconByAgama(item.agama)
    })
      .bindPopup(`
        <strong>${item.nama_tempat}</strong><br>
        Jenis: ${item.nama_jenis ?? '-'}<br>
        Agama: ${item.agama ?? '-'}<br>
        Distrik: ${item.nama_distrik ?? '-'}<br>
        Kelurahan: ${item.nama_kelurahan ?? '-'}<br>
        <hr class="my-2">
        <a href="<?= BASE_URL ?>/super-admin/tempat-ibadah/detail.php?id=${item.id_tempat}">
          Lihat Detail
        </a>
      `);

    markerLayer.addLayer(marker);
  });

  distrikLayer.addTo(map);
  kelurahanLayer.addTo(map);
  markerLayer.addTo(map);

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

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>