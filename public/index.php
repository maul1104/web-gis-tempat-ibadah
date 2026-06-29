<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'Beranda';

$total_tempat = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM tempat_ibadah 
    WHERE status = 'aktif'
"))['total'];

$total_distrik = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM distrik
"))['total'];

$total_kelurahan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM kelurahan
"))['total'];

$total_informasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM informasi_tempat_ibadah 
    WHERE status = 'disetujui'
"))['total'];

$informasi = mysqli_query($conn, "
    SELECT 
        informasi_tempat_ibadah.*,
        tempat_ibadah.nama_tempat
    FROM informasi_tempat_ibadah
    JOIN tempat_ibadah 
        ON informasi_tempat_ibadah.id_tempat = tempat_ibadah.id_tempat
    WHERE informasi_tempat_ibadah.status = 'disetujui'
    ORDER BY informasi_tempat_ibadah.tanggal DESC
    LIMIT 3
");

$statistik_agama = mysqli_query($conn, "
    SELECT 
        jenis_ibadah.agama,
        COUNT(tempat_ibadah.id_tempat) AS total
    FROM tempat_ibadah
    JOIN jenis_ibadah 
        ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
    WHERE tempat_ibadah.status = 'aktif'
    GROUP BY jenis_ibadah.agama
    ORDER BY total DESC
");

$statistik_distrik = mysqli_query($conn, "
    SELECT 
        distrik.nama_distrik,
        COUNT(tempat_ibadah.id_tempat) AS total
    FROM tempat_ibadah
    JOIN distrik 
        ON tempat_ibadah.id_distrik = distrik.id_distrik
    WHERE tempat_ibadah.status = 'aktif'
    GROUP BY distrik.id_distrik
    ORDER BY total DESC
    LIMIT 6
");

$label_agama = [];
$data_agama = [];

while ($row = mysqli_fetch_assoc($statistik_agama)) {
    $label_agama[] = $row['agama'];
    $data_agama[] = $row['total'];
}

$label_distrik = [];
$data_distrik_chart = [];

while ($row = mysqli_fetch_assoc($statistik_distrik)) {
    $label_distrik[] = $row['nama_distrik'];
    $data_distrik_chart[] = $row['total'];
}
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section id="hero">
  <div class="aur aur-a" style="top:-80px;left:-120px"></div>
  <div class="aur aur-b" style="top:180px;right:-180px"></div>
  <div class="aur aur-a" style="bottom:-80px;left:45%;transform:translateX(-50%);opacity:.4"></div>

  <div class="container position-relative" style="z-index:2">

    <div class="text-center">

      <div class="afu" style="animation-delay:.05s">
        <span class="hbadge">
          <span class="bdot"></span>
          Web GIS Persebaran Tempat Ibadah Kota Merauke
        </span>
      </div>

      <h1 class="h1 afu" style="animation-delay:.12s">
        Temukan Persebaran<br>
        <span class="gt">Tempat Ibadah</span>
      </h1>

      <p class="mx-auto afu" style="max-width:680px;font-size:clamp(.95rem,1.8vw,1.2rem);color:var(--tx2);margin-bottom:36px;animation-delay:.2s">
        Sistem informasi geografis untuk menampilkan lokasi tempat ibadah, wilayah distrik, kelurahan/kampung, jadwal ibadah, kegiatan, dan informasi keagamaan di Kota Merauke.
      </p>

      <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap afu" style="animation-delay:.28s">
        <a href="<?= BASE_URL ?>/peta.php" class="bgrd btn px-4 py-3 fs-6">
          Lihat Peta Persebaran
          <i class="fa-solid fa-map-location-dot ms-1"></i>
        </a>

        <a href="<?= BASE_URL ?>/tempat-ibadah.php" class="boc btn px-4 py-3 fs-6">
          <i class="fa-solid fa-place-of-worship me-2" style="color:var(--pur)"></i>
          Data Tempat Ibadah
        </a>
      </div>

      <div class="mt-5 afu" style="animation-delay:.4s">
        <p style="font-size:.71rem;color:var(--tx3);text-transform:uppercase;letter-spacing:.12em;margin-bottom:14px">
          Informasi GIS Kota Merauke
        </p>

        <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap">
          <span class="tlog">Masjid</span>
          <span class="tlog">Gereja</span>
          <span class="tlog">Pura</span>
          <span class="tlog">Vihara</span>
          <span class="tlog">Klenteng</span>
        </div>
      </div>

    </div>

    <div class="row justify-content-center mt-5">
      <div class="col-lg-11 adi">

        <div class="dwrap">
          <div class="dtbar">
            <span class="dd" style="background:#ff5f57"></span>
            <span class="dd" style="background:#ffbd2e"></span>
            <span class="dd" style="background:#28c840"></span>
            <span class="ms-auto me-auto" style="font-size:.76rem;color:var(--tx3)">
              Web GIS Tempat Ibadah - Kota Merauke
            </span>
          </div>

          <div class="dgrid">

            <div class="dside">
              <div style="font-size:.64rem;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);padding:0 10px 10px;font-weight:700">
                Menu GIS
              </div>

              <button class="dsi on"><i class="fa-solid fa-map"></i> Peta GIS</button>
              <button class="dsi"><i class="fa-solid fa-place-of-worship"></i> Tempat Ibadah</button>
              <button class="dsi"><i class="fa-solid fa-calendar-days"></i> Jadwal Ibadah</button>
              <button class="dsi"><i class="fa-regular fa-newspaper"></i> Informasi</button>
              <button class="dsi"><i class="fa-solid fa-layer-group"></i> Polygon Wilayah</button>
            </div>

            <div class="p-3">

              <div class="row g-2 mb-3">

                <div class="col-6 col-sm-3">
                  <div class="stpill">
                    <div style="font-size:1.4rem;font-weight:700" class="gt"><?= $total_tempat ?></div>
                    <div style="font-size:.67rem;color:var(--tx3)">Tempat Ibadah</div>
                  </div>
                </div>

                <div class="col-6 col-sm-3">
                  <div class="stpill">
                    <div style="font-size:1.4rem;font-weight:700"><?= $total_distrik ?></div>
                    <div style="font-size:.67rem;color:var(--tx3)">Distrik</div>
                  </div>
                </div>

                <div class="col-6 col-sm-3">
                  <div class="stpill">
                    <div style="font-size:1.4rem;font-weight:700"><?= $total_kelurahan ?></div>
                    <div style="font-size:.67rem;color:var(--tx3)">Kelurahan</div>
                  </div>
                </div>

                <div class="col-6 col-sm-3">
                  <div class="stpill">
                    <div style="font-size:1.4rem;font-weight:700"><?= $total_informasi ?></div>
                    <div style="font-size:.67rem;color:var(--tx3)">Informasi</div>
                  </div>
                </div>

              </div>

              <div class="row g-2">

                <div class="col-sm-7">
                  <div style="background:var(--bg3);border:1px solid var(--bd);border-radius:12px;padding:14px">
                    <div style="font-size:.73rem;color:var(--tx3);margin-bottom:10px;font-weight:600">
                      <i class="fa-solid fa-map-location-dot me-1"></i>
                      Layer Persebaran
                    </div>

                    <div style="display:grid;gap:10px">
                      <div class="cbbl cbai">
                        <strong>Polygon Distrik</strong><br>
                        Menampilkan batas area distrik.
                      </div>

                      <div class="cbbl cbai">
                        <strong>Polygon Kelurahan</strong><br>
                        Menampilkan batas kelurahan/kampung.
                      </div>

                      <div class="cbbl cbai">
                        <strong>Marker Tempat Ibadah</strong><br>
                        Menampilkan titik lokasi tempat ibadah.
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-sm-5">
                  <div style="background:var(--bg3);border:1px solid var(--bd);border-radius:12px;padding:12px;height:100%;display:flex;flex-direction:column;gap:8px">
                    <div style="font-size:.71rem;color:var(--tx3);font-weight:600">
                      <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:var(--pur);box-shadow:0 0 6px var(--pur);margin-right:6px;animation:bpls 2s infinite"></span>
                      Informasi Publik
                    </div>

                    <div class="cbbl cbus">
                      Cari tempat ibadah berdasarkan agama atau wilayah.
                    </div>

                    <div class="cbbl cbai">
                      Peta membantu masyarakat menemukan lokasi, jadwal, dan kegiatan tempat ibadah.
                    </div>
                  </div>
                </div>

              </div>

            </div>

          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<section id="proof">
  <div class="container" id="statistik">
    <div class="row g-3 align-items-center text-center">

      <div class="col-6 col-sm-3">
        <div class="pnum"><?= $total_tempat ?></div>
        <div class="plbl">Tempat Ibadah</div>
      </div>

      <div class="col-6 col-sm-3">
        <div class="pnum"><?= $total_distrik ?></div>
        <div class="plbl">Distrik</div>
      </div>

      <div class="col-6 col-sm-3">
        <div class="pnum"><?= $total_kelurahan ?></div>
        <div class="plbl">Kelurahan</div>
      </div>

      <div class="col-6 col-sm-3">
        <div class="pnum"><?= $total_informasi ?></div>
        <div class="plbl">Informasi</div>
      </div>

    </div>

    <!--<div class="lscroll">
      <div class="ltrack">
        <span class="lbr">Masjid</span>
        <span class="lbr">Gereja</span>
        <span class="lbr">Pura</span>
        <span class="lbr">Vihara</span>
        <span class="lbr">Klenteng</span>
        <span class="lbr">Jadwal</span>
        <span class="lbr">Kegiatan</span>
        <span class="lbr">GIS</span>
        <span class="lbr">Polygon</span>
        <span class="lbr">Marker</span>
      </div>
    </div>-->

  </div>
</section>

<section id="statistik-publik" class="sp" style="background:var(--bg2)">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">Statistik Publik</span>
      <h2 class="stitle">
        Statistik Persebaran <span class="gt">Tempat Ibadah</span>
      </h2>
      <p class="ssub mx-auto">
        Ringkasan data tempat ibadah aktif berdasarkan agama dan distrik di Kota Merauke.
      </p>
    </div>

    <div class="row g-4">

      <div class="col-lg-6 rv">
        <div class="gc p-4 h-100">
          <h5 class="mb-3">Jumlah Tempat Ibadah per Agama</h5>
          <canvas id="chartAgama" height="180"></canvas>
        </div>
      </div>

      <div class="col-lg-6 rv">
        <div class="gc p-4 h-100">
          <h5 class="mb-3">Jumlah Tempat Ibadah per Distrik</h5>
          <canvas id="chartDistrik" height="180"></canvas>
        </div>
      </div>

    </div>

  </div>
</section>

<section id="fitur" class="sp" style="background:var(--bg2)">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">Fitur</span>
      <h2 class="stitle">
        Informasi Tempat Ibadah Berbasis <span class="gt">GIS</span>
      </h2>
      <p class="ssub mx-auto">
        Sistem ini menyediakan peta persebaran dan informasi publik tempat ibadah di Kota Merauke.
      </p>
    </div>

    <div class="row g-3">

      <div class="col-md-4 rv">
        <div class="gc p-4 h-100">
          <div class="ftico"><i class="fa-solid fa-map-location-dot"></i></div>
          <h3 class="fs-5 fw-semibold mb-2">Peta Persebaran</h3>
          <p style="font-size:.875rem;color:var(--tx2)">
            Menampilkan titik lokasi tempat ibadah beserta polygon distrik dan kelurahan.
          </p>
          <span class="ftag">Leaflet GIS</span>
        </div>
      </div>

      <div class="col-md-4 rv">
        <div class="gc p-4 h-100">
          <div class="ftico"><i class="fa-solid fa-filter"></i></div>
          <h3 class="fs-5 fw-semibold mb-2">Filter Data</h3>
          <p style="font-size:.875rem;color:var(--tx2)">
            Masyarakat dapat mencari tempat ibadah berdasarkan agama, jenis, dan wilayah.
          </p>
          <span class="ftag">Pencarian Cepat</span>
        </div>
      </div>

      <div class="col-md-4 rv">
        <div class="gc p-4 h-100">
          <div class="ftico"><i class="fa-solid fa-calendar-days"></i></div>
          <h3 class="fs-5 fw-semibold mb-2">Jadwal Ibadah</h3>
          <p style="font-size:.875rem;color:var(--tx2)">
            Menampilkan jadwal ibadah rutin maupun jadwal khusus.
          </p>
          <span class="ftag">Terbaru</span>
        </div>
      </div>

    </div>

  </div>
</section>

<section id="informasi" class="sp">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">Informasi</span>
      <h2 class="stitle">
        Informasi & Kegiatan <span class="gt">Terbaru</span>
      </h2>
      <p class="ssub mx-auto">
        Informasi yang sudah diverifikasi oleh Super Admin.
      </p>
    </div>

    <div class="row g-3">

      <?php if (mysqli_num_rows($informasi) > 0) : ?>
        <?php while ($row = mysqli_fetch_assoc($informasi)) : ?>

          <div class="col-md-4 rv">
            <div class="gc p-4 h-100">

              <div class="ftico">
                <i class="fa-regular fa-newspaper"></i>
              </div>

              <h3 class="fs-5 fw-semibold mb-2">
                <?= e($row['judul']) ?>
              </h3>

              <p style="font-size:.875rem;color:var(--tx2)">
                <?= e(substr(strip_tags($row['isi']), 0, 130)) ?>...
              </p>

              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="ftag">
                  <?= e($row['tanggal'] ?? '-') ?>
                </span>

                <a href="<?= BASE_URL ?>/informasi.php" style="color:var(--pur);font-size:.875rem;font-weight:600">
                  Lihat
                </a>
              </div>

            </div>
          </div>

        <?php endwhile; ?>
      <?php else : ?>

        <div class="col-12">
          <div class="gc p-5 text-center">
            <i class="fa-regular fa-newspaper mb-3" style="font-size:48px;color:var(--pur)"></i>
            <h5>Belum ada informasi</h5>
            <p style="color:var(--tx2)">Informasi atau kegiatan yang sudah diverifikasi belum tersedia.</p>
          </div>
        </div>

      <?php endif; ?>

    </div>

  </div>
</section>

<section id="faq" class="sp" style="background:var(--bg2)">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">FAQ</span>
      <h2 class="stitle">
        Pertanyaan <span class="gt">Umum</span>
      </h2>
    </div>

    <div class="row justify-content-center rv">
      <div class="col-lg-8">

        <div class="accordion acco" id="faqAcc">

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                Apa fungsi Web GIS Tempat Ibadah?
              </button>
            </h2>
            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                Sistem ini digunakan untuk melihat persebaran lokasi tempat ibadah di Kota Merauke dalam bentuk peta digital.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                Apakah masyarakat harus login?
              </button>
            </h2>
            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                Tidak. Masyarakat dapat melihat peta, data tempat ibadah, informasi, dan jadwal tanpa login.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                Bagaimana cara menuju ke lokasi tempat ibadah?
              </button>
            </h2>
            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
              <div class="accordion-body">
                 Pada halaman detail tempat ibadah tersedia tombol <strong>Rute ke Lokasi</strong> yang akan mengarahkan pengguna ke Google Maps untuk mendapatkan petunjuk arah menuju lokasi tempat ibadah.
            </div>
          </div>

        </div>

      </div>
    </div>

  </div>
</section>

<section id="cta">
  <div class="aur aur-a" style="top:50%;left:50%;transform:translate(-50%,-50%)"></div>

  <div class="container position-relative" style="z-index:2">
    <div class="rv text-center">

      <span class="hbadge mb-4 d-inline-flex">
        <span class="bdot"></span>
        Sistem Informasi Geografis
      </span>

      <h2 style="font-size:clamp(2rem,5vw,3.8rem);font-weight:700;letter-spacing:-.025em;line-height:1.1;margin-bottom:18px">
        Jelajahi Persebaran<br>
        <span class="gt">Tempat Ibadah Merauke</span>
      </h2>

      <p style="font-size:1.05rem;color:var(--tx2);max-width:560px;margin:0 auto 36px">
        Akses peta GIS, informasi kegiatan, jadwal ibadah, dan detail tempat ibadah secara mudah.
      </p>

      <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
        <a href="<?= BASE_URL ?>/peta.php" class="bgrd btn px-4 py-3 fs-6">
          Buka Peta GIS
          <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>

        <a href="<?= BASE_URL ?>/auth/login.php" class="boc btn px-4 py-3 fs-6">
          <i class="fa-regular fa-user me-2"></i>
          Login Admin
        </a>
      </div>

    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const labelAgama = <?= json_encode($label_agama) ?>;
  const dataAgama = <?= json_encode($data_agama) ?>;

  const labelDistrik = <?= json_encode($label_distrik) ?>;
  const dataDistrik = <?= json_encode($data_distrik_chart) ?>;

  if (document.getElementById('chartAgama')) {
    new Chart(document.getElementById('chartAgama'), {
      type: 'doughnut',
      data: {
        labels: labelAgama,
        datasets: [{
          data: dataAgama
        }]
      }
    });
  }

  if (document.getElementById('chartDistrik')) {
    new Chart(document.getElementById('chartDistrik'), {
      type: 'bar',
      data: {
        labels: labelDistrik,
        datasets: [{
          label: 'Jumlah Tempat Ibadah',
          data: dataDistrik
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              precision: 0
            }
          }
        }
      }
    });
  }
});
</script>

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>