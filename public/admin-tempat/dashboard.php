<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/role_admin_tempat.php';

$page_title = 'Dashboard';
$active = 'dashboard';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan data tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query_tempat = get_tempat_ibadah_by_id($id_tempat);
$tempat = mysqli_fetch_assoc($query_tempat);

if (!$tempat) {
    set_flash('danger', 'Data tempat ibadah tidak ditemukan.');
    redirect(BASE_URL . '/auth/logout.php');
}

$total_informasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM informasi_tempat_ibadah
    WHERE id_tempat = $id_tempat
"))['total'];

$total_jadwal = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM jadwal_ibadah
    WHERE id_tempat = $id_tempat
"))['total'];

$total_galeri = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM galeri_tempat_ibadah
    WHERE id_tempat = $id_tempat
"))['total'];

$informasi_terbaru = mysqli_query($conn, "
    SELECT *
    FROM informasi_tempat_ibadah
    WHERE id_tempat = $id_tempat
    ORDER BY id_informasi DESC
    LIMIT 5
");

$jadwal_terbaru = mysqli_query($conn, "
    SELECT *
    FROM jadwal_ibadah
    WHERE id_tempat = $id_tempat
    ORDER BY id_jadwal DESC
    LIMIT 5
");

$q_kelurahan = mysqli_query($conn, "
    SELECT geojson
    FROM kelurahan
    WHERE id_kelurahan = '{$tempat['id_kelurahan']}'
");

$data_kelurahan = mysqli_fetch_assoc($q_kelurahan);
$geojson_kelurahan = $data_kelurahan['geojson'] ?? null;
?>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/header.php'; ?>

<style>
  #map-admin-tempat {
    height: 450px;
    width: 100%;
    border-radius: 15px;
    z-index: 1;
  }

  .foto-tempat-dashboard {
    width: 100%;
    height: 230px;
    object-fit: cover;
    border-radius: 15px;
  }
</style>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Total Informasi</p>
        <h5 class="font-weight-bolder mb-0"><?= $total_informasi ?></h5>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Total Jadwal</p>
        <h5 class="font-weight-bolder mb-0"><?= $total_jadwal ?></h5>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Total Galeri</p>
        <h5 class="font-weight-bolder mb-0"><?= $total_galeri ?></h5>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Status Tempat</p>

        <?php if ($tempat['status'] === 'aktif') : ?>
          <h5 class="font-weight-bolder mb-0 text-success">Aktif</h5>
        <?php else : ?>
          <h5 class="font-weight-bolder mb-0 text-secondary">Nonaktif</h5>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>

<div class="row mt-4">

  <div class="col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Profil Tempat Ibadah</h6>
      </div>

      <div class="card-body">

        <?php if (!empty($tempat['foto'])) : ?>
          <img 
            src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($tempat['foto']) ?>" 
            class="foto-tempat-dashboard mb-3"
            alt="Foto Tempat Ibadah"
          >
        <?php else : ?>
          <div class="bg-gradient-info foto-tempat-dashboard mb-3 d-flex align-items-center justify-content-center">
            <i class="ni ni-shop text-white" style="font-size: 55px;"></i>
          </div>
        <?php endif; ?>

        <p class="text-sm mb-1 text-muted">Nama Tempat Ibadah</p>
        <h6><?= e($tempat['nama_tempat']) ?></h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Jenis / Agama</p>
        <h6>
          <?= e($tempat['nama_jenis'] ?? '-') ?>
          <span class="badge bg-gradient-info ms-1">
            <?= e($tempat['agama'] ?? '-') ?>
          </span>
        </h6>

        <hr>

        <p class="text-sm mb-1 text-muted">Wilayah</p>
        <h6><?= e($tempat['nama_distrik'] ?? '-') ?></h6>
        <p class="text-sm text-secondary mb-0">
          <?= e($tempat['nama_kelurahan'] ?? '-') ?>
        </p>

        <hr>

        <p class="text-sm mb-1 text-muted">Alamat</p>
        <p class="text-sm mb-0">
          <?= e($tempat['alamat'] ?? '-') ?>
        </p>

        <div class="mt-4">
          <a href="<?= BASE_URL ?>/admin-tempat/profil-tempat.php" class="btn bg-gradient-info mb-0 w-100">
            Lihat Profil Lengkap
          </a>
        </div>

      </div>
    </div>
  </div>

  <div class="col-lg-8 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Peta Lokasi Tempat Ibadah</h6>
        <p class="text-sm mb-0">
          Marker menunjukkan lokasi tempat ibadah yang dikelola.
        </p>
      </div>

      <div class="card-body">
        <div id="map-admin-tempat"></div>
      </div>
    </div>
  </div>

</div>

<div class="row mt-2">

  <div class="col-lg-6 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Informasi / Kegiatan Terbaru</h6>
      </div>

      <div class="card-body">

        <?php if (mysqli_num_rows($informasi_terbaru) > 0) : ?>
          <?php while ($info = mysqli_fetch_assoc($informasi_terbaru)) : ?>

            <div class="d-flex justify-content-between align-items-start border-bottom py-2">
              <div>
                <h6 class="text-sm mb-1"><?= e($info['judul']) ?></h6>
                <p class="text-xs text-secondary mb-0">
                  <?= e($info['tanggal'] ?? '-') ?>
                </p>
              </div>

              <?php if ($info['status'] === 'pending') : ?>
                <span class="badge bg-gradient-warning">Pending</span>
              <?php elseif ($info['status'] === 'disetujui') : ?>
                <span class="badge bg-gradient-success">Disetujui</span>
              <?php else : ?>
                <span class="badge bg-gradient-danger">Ditolak</span>
              <?php endif; ?>
            </div>

          <?php endwhile; ?>
        <?php else : ?>
          <p class="text-sm text-muted mb-0">
            Belum ada informasi atau kegiatan.
          </p>
        <?php endif; ?>

      </div>
    </div>
  </div>

  <div class="col-lg-6 mb-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Jadwal Ibadah Terbaru</h6>
      </div>

      <div class="card-body">

        <?php if (mysqli_num_rows($jadwal_terbaru) > 0) : ?>
          <?php while ($jadwal = mysqli_fetch_assoc($jadwal_terbaru)) : ?>

            <div class="d-flex justify-content-between align-items-start border-bottom py-2">
              <div>
                <h6 class="text-sm mb-1"><?= e($jadwal['nama_jadwal']) ?></h6>
                <p class="text-xs text-secondary mb-0">
                  <?= e($jadwal['hari'] ?? '-') ?> 
                  <?= !empty($jadwal['tanggal']) ? ' | ' . e($jadwal['tanggal']) : '' ?>
                </p>
              </div>

              <span class="badge bg-gradient-info">
                <?= e($jadwal['jam_mulai']) ?>
              </span>
            </div>

          <?php endwhile; ?>
        <?php else : ?>
          <p class="text-sm text-muted mb-0">
            Belum ada jadwal ibadah.
          </p>
        <?php endif; ?>

      </div>
    </div>
  </div>

</div>

<script>
  const lat = <?= !empty($tempat['latitude']) ? $tempat['latitude'] : '-8.4932' ?>;
  const lng = <?= !empty($tempat['longitude']) ? $tempat['longitude'] : '140.4018' ?>;

  const map = L.map('map-admin-tempat').setView([lat, lng], 16);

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
      <strong><?= e($tempat['nama_tempat']) ?></strong><br>
      <?= e($tempat['alamat'] ?? '-') ?>
    `)
    .openPopup();
</script>

<?php require_once __DIR__ . '/../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../layouts/admin-tempat/scripts.php'; ?>