<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'Detail Tempat Ibadah';

$id = get('id');

$query = get_tempat_ibadah_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data || $data['status'] !== 'aktif') {
    redirect(BASE_URL . '/tempat-ibadah.php');
}

$id_tempat = (int) $data['id_tempat'];

$q_kelurahan = mysqli_query($conn, "
    SELECT geojson
    FROM kelurahan
    WHERE id_kelurahan = '{$data['id_kelurahan']}'
");

$data_kelurahan = mysqli_fetch_assoc($q_kelurahan);
$geojson_kelurahan = $data_kelurahan['geojson'] ?? null;

$jadwal = mysqli_query($conn, "
    SELECT *
    FROM jadwal_ibadah
    WHERE id_tempat = $id_tempat
    AND status = 'aktif'
    ORDER BY 
        FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'),
        jam_mulai ASC
");

$informasi = mysqli_query($conn, "
    SELECT *
    FROM informasi_tempat_ibadah
    WHERE id_tempat = $id_tempat
    AND status = 'disetujui'
    ORDER BY id_informasi DESC
    LIMIT 3
");

$galeri = mysqli_query($conn, "
    SELECT *
    FROM galeri_tempat_ibadah
    WHERE id_tempat = $id_tempat
    ORDER BY id_galeri DESC
    LIMIT 6
");
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
  .detail-cover {
    width: 100%;
    height: 420px;
    object-fit: cover;
    border-radius: 24px;
  }

  .detail-cover-empty {
    width: 100%;
    height: 420px;
    background: var(--bg3);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .detail-box {
    background: var(--bg2);
    border: 1px solid var(--bd);
    border-radius: 22px;
    padding: 24px;
  }

  #map-detail-public {
    height: 430px;
    width: 100%;
    border-radius: 20px;
    z-index: 1;
  }

  .info-row {
    padding: 13px 0;
    border-bottom: 1px solid var(--bd);
  }

  .info-row:last-child {
    border-bottom: 0;
  }

  .galeri-public-img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 16px;
  }
</style>

<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section class="sp" style="padding-top:140px;">
  <div class="container">

    <div class="mb-4">
      <a href="<?= BASE_URL ?>/tempat-ibadah.php" class="boc btn px-3 py-2">
        <i class="fa-solid fa-arrow-left me-1"></i>
        Kembali
      </a>
    </div>

    <div class="row g-4">

      <div class="col-lg-8">

        <?php if (!empty($data['foto'])) : ?>
          <img 
            src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($data['foto']) ?>" 
            class="detail-cover mb-4"
            alt="<?= e($data['nama_tempat']) ?>"
          >
        <?php else : ?>
          <div class="detail-cover-empty mb-4">
            <i class="fa-solid fa-place-of-worship" style="font-size:80px;color:var(--pur)"></i>
          </div>
        <?php endif; ?>

        <div class="detail-box mb-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="ftag"><?= e($data['agama'] ?? '-') ?></span>
            <span class="ftag"><?= e($data['nama_jenis'] ?? '-') ?></span>
          </div>

          <h1 class="stitle mb-3" style="font-size:clamp(2rem,4vw,3rem)">
            <?= e($data['nama_tempat']) ?>
          </h1>

          <p style="font-size:1rem;color:var(--tx2);line-height:1.8;">
            <?= nl2br(e($data['deskripsi'] ?? 'Belum ada deskripsi.')) ?>
          </p>
        </div>

        <div class="detail-box mb-4">
          <h4 class="mb-3">Peta Lokasi</h4>
          <div id="map-detail-public"></div>
        </div>

        <div class="detail-box mb-4">
          <h4 class="mb-4">Jadwal Ibadah</h4>

          <?php if (mysqli_num_rows($jadwal) > 0) : ?>
            <?php while ($j = mysqli_fetch_assoc($jadwal)) : ?>
              <div class="info-row d-flex justify-content-between align-items-start gap-3">
                <div>
                  <h6 class="mb-1"><?= e($j['nama_jadwal']) ?></h6>
                  <p class="mb-0" style="font-size:.875rem;color:var(--tx2)">
                    <?= e($j['hari'] ?: '-') ?>
                    <?= !empty($j['tanggal']) ? ' | ' . e($j['tanggal']) : '' ?>
                  </p>
                  <?php if (!empty($j['keterangan'])) : ?>
                    <p class="mb-0 mt-2" style="font-size:.82rem;color:var(--tx3)">
                      <?= e($j['keterangan']) ?>
                    </p>
                  <?php endif; ?>
                </div>

                <span class="ftag">
                  <?= e($j['jam_mulai']) ?>
                  <?= !empty($j['jam_selesai']) ? ' - ' . e($j['jam_selesai']) : '' ?>
                </span>
              </div>
            <?php endwhile; ?>
          <?php else : ?>
            <p style="color:var(--tx2)">Belum ada jadwal ibadah aktif.</p>
          <?php endif; ?>
        </div>

        <div class="detail-box">
          <h4 class="mb-4">Informasi / Kegiatan Terbaru</h4>

          <?php if (mysqli_num_rows($informasi) > 0) : ?>
            <?php while ($info = mysqli_fetch_assoc($informasi)) : ?>
              <div class="info-row">
                <span class="ftag mb-2"><?= e($info['tanggal'] ?? '-') ?></span>
                <h6 class="mt-2 mb-2"><?= e($info['judul']) ?></h6>
                <p style="font-size:.875rem;color:var(--tx2)">
                  <?= e(substr(strip_tags($info['isi']), 0, 180)) ?>...
                </p>
                <a href="<?= BASE_URL ?>/detail-informasi.php?id=<?= $info['id_informasi'] ?>" style="color:var(--pur);font-weight:600">
                  Baca Selengkapnya
                </a>
              </div>
            <?php endwhile; ?>
          <?php else : ?>
            <p style="color:var(--tx2)">Belum ada informasi atau kegiatan.</p>
          <?php endif; ?>
        </div>

      </div>

      <div class="col-lg-4">

        <div class="detail-box mb-4">
          <h5 class="mb-3">Informasi Lokasi</h5>

          <div class="info-row">
            <p class="mb-1" style="color:var(--tx3);font-size:.8rem">Jenis / Agama</p>
            <h6><?= e($data['nama_jenis'] ?? '-') ?> - <?= e($data['agama'] ?? '-') ?></h6>
          </div>

          <div class="info-row">
            <p class="mb-1" style="color:var(--tx3);font-size:.8rem">Distrik</p>
            <h6><?= e($data['nama_distrik'] ?? '-') ?></h6>
          </div>

          <div class="info-row">
            <p class="mb-1" style="color:var(--tx3);font-size:.8rem">Kelurahan / Kampung</p>
            <h6><?= e($data['nama_kelurahan'] ?? '-') ?></h6>
          </div>

          <div class="info-row">
            <p class="mb-1" style="color:var(--tx3);font-size:.8rem">Alamat</p>
            <p class="mb-0" style="color:var(--tx2)">
              <?= e($data['alamat'] ?? '-') ?>
            </p>
          </div>

          <div class="info-row">
            <p class="mb-1" style="color:var(--tx3);font-size:.8rem">Koordinat</p>
            <p class="mb-0" style="color:var(--tx2)">
              <?= e($data['latitude']) ?>, <?= e($data['longitude']) ?>
            </p>
          </div>

          <div class="mt-4">
            <a href="<?= BASE_URL ?>/peta.php" class="bgrd btn w-100 py-2 mb-2">
            Lihat di Peta GIS
            </a>

            <a 
            href="https://www.google.com/maps/dir/?api=1&destination=<?= e($data['latitude']) ?>,<?= e($data['longitude']) ?>"
            target="_blank"
            class="boc btn w-100 py-2"
            >
            <i class="fa-solid fa-route me-1"></i>
            Rute ke Lokasi
            </a>
          </div>
        </div>

        <div class="detail-box">
          <h5 class="mb-3">Galeri</h5>

          <?php if (mysqli_num_rows($galeri) > 0) : ?>
            <div class="row g-3">
              <?php while ($g = mysqli_fetch_assoc($galeri)) : ?>
                <div class="col-6">
                  <img 
                    src="<?= BASE_URL ?>/../uploads/galeri/<?= e($g['foto']) ?>" 
                    class="galeri-public-img"
                    alt="Galeri"
                  >
                </div>
              <?php endwhile; ?>
            </div>
          <?php else : ?>
            <p style="color:var(--tx2)">Belum ada galeri foto.</p>
          <?php endif; ?>
        </div>

      </div>

    </div>

  </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
  const lat = <?= !empty($data['latitude']) ? $data['latitude'] : '-8.4932' ?>;
  const lng = <?= !empty($data['longitude']) ? $data['longitude'] : '140.4018' ?>;

  const map = L.map('map-detail-public').setView([lat, lng], 16);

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

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>