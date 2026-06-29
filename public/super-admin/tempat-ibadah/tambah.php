<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$page_title = 'Tambah Tempat Ibadah';
$active = 'tempat_ibadah';

$data_jenis = get_all_jenis_ibadah();
$data_distrik = get_all_distrik();
$data_kelurahan = get_all_kelurahan();

$kelurahan_js = [];

$q_kel = mysqli_query($conn, "
    SELECT 
        kelurahan.*,
        distrik.nama_distrik
    FROM kelurahan
    JOIN distrik ON kelurahan.id_distrik = distrik.id_distrik
");

while ($k = mysqli_fetch_assoc($q_kel)) {
    $kelurahan_js[] = $k;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $id_jenis = input('id_jenis');
    $id_distrik = input('id_distrik');
    $id_kelurahan = input('id_kelurahan');
    $nama_tempat = input('nama_tempat');
    $alamat = input('alamat');
    $latitude = clean_decimal($_POST['latitude'] ?? '');
    $longitude = clean_decimal($_POST['longitude'] ?? '');
    $deskripsi = input('deskripsi');
    $status = input('status');

    if (
        $id_jenis == '' ||
        $id_distrik == '' ||
        $id_kelurahan == '' ||
        $nama_tempat == '' ||
        $latitude == '' ||
        $longitude == ''
    ) {
        set_flash('danger', 'Data wajib belum lengkap. Pastikan titik lokasi sudah dipilih pada peta.');
        redirect('tambah.php');
    }

    $foto_name = null;

    if (!empty($_FILES['foto']['name'])) {
        $upload = upload_image($_FILES['foto'], 'tempat-ibadah');

        if (!$upload['status']) {
            set_flash('danger', $upload['message']);
            redirect('tambah.php');
        }

        $foto_name = $upload['file_name'];
    }

    $id_jenis = (int) $id_jenis;
    $id_distrik = (int) $id_distrik;
    $id_kelurahan = (int) $id_kelurahan;

    $nama_tempat = mysqli_real_escape_string($conn, $nama_tempat);
    $alamat = mysqli_real_escape_string($conn, $alamat);
    $latitude = mysqli_real_escape_string($conn, $latitude);
    $longitude = mysqli_real_escape_string($conn, $longitude);
    $deskripsi = mysqli_real_escape_string($conn, $deskripsi);
    $foto_name = mysqli_real_escape_string($conn, $foto_name);
    $status = mysqli_real_escape_string($conn, $status);

    mysqli_query($conn, "
        INSERT INTO tempat_ibadah (
            id_jenis,
            id_distrik,
            id_kelurahan,
            nama_tempat,
            alamat,
            latitude,
            longitude,
            deskripsi,
            foto,
            status
        ) VALUES (
            $id_jenis,
            $id_distrik,
            $id_kelurahan,
            '$nama_tempat',
            '$alamat',
            '$latitude',
            '$longitude',
            '$deskripsi',
            '$foto_name',
            '$status'
        )
    ");

    set_flash('success', 'Data tempat ibadah berhasil ditambahkan.');
    redirect('index.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/super-admin/header.php'; ?>

<style>
  #map-tempat {
    height: 500px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }
</style>

<?php require_once __DIR__ . '/../../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
  <div class="col-12">

    <div class="card">
      <div class="card-header pb-0">
        <h6>Tambah Tempat Ibadah</h6>
        <p class="text-sm mb-0">
          Pilih wilayah, lalu klik pada peta untuk menentukan titik lokasi tempat ibadah.
        </p>
      </div>

      <div class="card-body">

        <form method="POST" enctype="multipart/form-data">
          <?= csrf_field(); ?>

          <div class="row">

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Nama Tempat Ibadah</label>
                <input 
                  type="text" 
                  name="nama_tempat" 
                  class="form-control"
                  placeholder="Contoh: Masjid Al-Ikhlas"
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Jenis Tempat Ibadah</label>
                <select name="id_jenis" class="form-control" required>
                  <option value="">-- Pilih Jenis --</option>

                  <?php while ($jenis = mysqli_fetch_assoc($data_jenis)) : ?>
                    <option value="<?= $jenis['id_jenis'] ?>">
                      <?= e($jenis['nama_jenis']) ?> - <?= e($jenis['agama']) ?>
                    </option>
                  <?php endwhile; ?>

                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Distrik</label>
                <select name="id_distrik" id="id_distrik" class="form-control" required>
                  <option value="">-- Pilih Distrik --</option>

                  <?php while ($distrik = mysqli_fetch_assoc($data_distrik)) : ?>
                    <option value="<?= $distrik['id_distrik'] ?>">
                      <?= e($distrik['nama_distrik']) ?>
                    </option>
                  <?php endwhile; ?>

                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Kelurahan / Kampung</label>
                <select name="id_kelurahan" id="id_kelurahan" class="form-control" required>
                  <option value="">-- Pilih Kelurahan / Kampung --</option>

                  <?php while ($kel = mysqli_fetch_assoc($data_kelurahan)) : ?>
                    <option 
                      value="<?= $kel['id_kelurahan'] ?>"
                      data-distrik="<?= $kel['id_distrik'] ?>"
                    >
                      <?= e($kel['nama_kelurahan']) ?>
                    </option>
                  <?php endwhile; ?>

                </select>
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea 
                  name="alamat" 
                  class="form-control" 
                  rows="3"
                  placeholder="Masukkan alamat lengkap"
                ></textarea>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Latitude</label>
                <input 
                  type="text" 
                  name="latitude" 
                  id="latitude"
                  class="form-control"
                  readonly
                  required
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Longitude</label>
                <input 
                  type="text" 
                  name="longitude" 
                  id="longitude"
                  class="form-control"
                  readonly
                  required
                >
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Tentukan Titik Lokasi</label>
                <div id="map-tempat"></div>
                <small class="text-muted">
                  Setelah memilih kelurahan/kampung, peta akan otomatis mengarah ke area tersebut. Klik peta untuk menentukan titik tempat ibadah.
                </small>
              </div>
            </div>

            <div class="col-md-12">
              <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea 
                  name="deskripsi" 
                  class="form-control" 
                  rows="4"
                  placeholder="Deskripsi singkat tempat ibadah"
                ></textarea>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Foto</label>
                <input 
                  type="file" 
                  name="foto" 
                  class="form-control"
                  accept=".jpg,.jpeg,.png"
                >
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                  <option value="aktif">Aktif</option>
                  <option value="nonaktif">Nonaktif</option>
                </select>
              </div>
            </div>

          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="index.php" class="btn btn-light mb-0">Kembali</a>
            <button type="submit" class="btn bg-gradient-info mb-0">
              Simpan Data
            </button>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>

<script>
  const kelurahanData = <?= json_encode($kelurahan_js) ?>;

  const map = L.map('map-tempat').setView([-8.4932, 140.4018], 12);

  const hybrid = L.tileLayer(
    'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
    {
      maxZoom: 20,
      attribution: 'Google Hybrid'
    }
  );

  hybrid.addTo(map);

  let marker = null;
  let kelurahanLayer = null;

  const distrikSelect = document.getElementById('id_distrik');
  const kelurahanSelect = document.getElementById('id_kelurahan');

  const allKelurahanOptions = Array.from(kelurahanSelect.options);

  distrikSelect.addEventListener('change', function () {
    const idDistrik = this.value;

    kelurahanSelect.innerHTML = '';

    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.textContent = '-- Pilih Kelurahan / Kampung --';
    kelurahanSelect.appendChild(defaultOption);

    allKelurahanOptions.forEach(option => {
      if (option.value === '') {
        return;
      }

      if (option.dataset.distrik === idDistrik) {
        kelurahanSelect.appendChild(option.cloneNode(true));
      }
    });
  });

  kelurahanSelect.addEventListener('change', function () {
    const idKelurahan = this.value;

    const selectedKelurahan = kelurahanData.find(item => {
      return item.id_kelurahan == idKelurahan;
    });

    if (!selectedKelurahan) {
      return;
    }

    if (kelurahanLayer) {
      map.removeLayer(kelurahanLayer);
      kelurahanLayer = null;
    }

    if (selectedKelurahan.geojson) {
      const geojson = JSON.parse(selectedKelurahan.geojson);

      kelurahanLayer = L.geoJSON(geojson, {
        style: {
          color: '#17c1e8',
          weight: 3,
          fillColor: '#17c1e8',
          fillOpacity: 0.18
        }
      }).addTo(map);

      map.fitBounds(kelurahanLayer.getBounds());
    }
  });

  map.on('click', function (e) {
    const lat = e.latlng.lat.toFixed(7);
    const lng = e.latlng.lng.toFixed(7);

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    if (marker) {
      marker.setLatLng(e.latlng);
    } else {
      marker = L.marker(e.latlng).addTo(map);
    }

    marker.bindPopup('Titik tempat ibadah dipilih').openPopup();
  });
</script>

<?php require_once __DIR__ . '/../../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/super-admin/scripts.php'; ?>