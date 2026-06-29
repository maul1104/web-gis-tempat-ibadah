<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'Informasi / Kegiatan';

$keyword = $_GET['keyword'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';

$where = "WHERE informasi_tempat_ibadah.status = 'disetujui'";

if ($keyword != '') {
    $keyword_safe = mysqli_real_escape_string($conn, $keyword);

    $where .= " AND (
        informasi_tempat_ibadah.judul LIKE '%$keyword_safe%'
        OR informasi_tempat_ibadah.isi LIKE '%$keyword_safe%'
        OR tempat_ibadah.nama_tempat LIKE '%$keyword_safe%'
    )";
}

if ($tanggal != '') {
    $tanggal_safe = mysqli_real_escape_string($conn, $tanggal);
    $where .= " AND informasi_tempat_ibadah.tanggal = '$tanggal_safe'";
}

$data_informasi = mysqli_query($conn, "
    SELECT 
        informasi_tempat_ibadah.*,
        tempat_ibadah.nama_tempat,
        jenis_ibadah.nama_jenis,
        jenis_ibadah.agama
    FROM informasi_tempat_ibadah
    JOIN tempat_ibadah 
        ON informasi_tempat_ibadah.id_tempat = tempat_ibadah.id_tempat
    LEFT JOIN jenis_ibadah 
        ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
    $where
    ORDER BY informasi_tempat_ibadah.id_informasi DESC
");
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>

<style>
  .news-card {
    background: var(--bg2);
    border: 1px solid var(--bd);
    border-radius: 22px;
    overflow: hidden;
    height: 100%;
    transition: .3s;
  }

  .news-card:hover {
    transform: translateY(-6px);
    border-color: rgba(139,92,246,.45);
  }

  .news-img {
    width: 100%;
    height: 230px;
    object-fit: cover;
  }

  .news-img-empty {
    width: 100%;
    height: 230px;
    background: var(--bg3);
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .filter-box {
    background: var(--bg3);
    border: 1px solid var(--bd);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 30px;
  }

  .news-meta {
    font-size: .8rem;
    color: var(--tx3);
  }
</style>

<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section class="sp" style="padding-top:140px;">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">Informasi</span>
      <h2 class="stitle">
        Informasi & Kegiatan <span class="gt">Tempat Ibadah</span>
      </h2>
      <p class="ssub mx-auto">
        Berisi pengumuman, kegiatan, dan informasi hari raya dari tempat ibadah yang sudah diverifikasi.
      </p>
    </div>

    <div class="filter-box rv">
      <form method="GET">
        <div class="row g-3 align-items-end">

          <div class="col-md-7">
            <label class="form-label">Cari Informasi</label>
            <input 
              type="text" 
              name="keyword" 
              class="form-control"
              placeholder="Cari judul, isi informasi, atau tempat ibadah..."
              value="<?= e($keyword) ?>"
            >
          </div>

          <div class="col-md-3">
            <label class="form-label">Tanggal</label>
            <input 
              type="date" 
              name="tanggal" 
              class="form-control"
              value="<?= e($tanggal) ?>"
            >
          </div>

          <div class="col-md-2">
            <button type="submit" class="bgrd btn w-100 py-2">
              Cari
            </button>
          </div>

        </div>
      </form>
    </div>

    <div class="row g-4">

      <?php if (mysqli_num_rows($data_informasi) > 0) : ?>
        <?php while ($row = mysqli_fetch_assoc($data_informasi)) : ?>

          <div class="col-lg-4 col-md-6 rv">
            <div class="news-card">

              <?php if (!empty($row['foto'])) : ?>
                <img 
                  src="<?= BASE_URL ?>/../uploads/informasi/<?= e($row['foto']) ?>" 
                  class="news-img"
                  alt="<?= e($row['judul']) ?>"
                >
              <?php else : ?>
                <div class="news-img-empty">
                  <i class="fa-regular fa-newspaper" style="font-size:60px;color:var(--pur)"></i>
                </div>
              <?php endif; ?>

              <div class="p-4">

                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                  <span class="ftag">
                    <?= e($row['tanggal'] ?? '-') ?>
                  </span>

                  <span class="ftag">
                    <?= e($row['agama'] ?? '-') ?>
                  </span>
                </div>

                <h3 class="fs-5 fw-semibold mb-2">
                  <?= e($row['judul']) ?>
                </h3>

                <p class="news-meta mb-2">
                  <i class="fa-solid fa-place-of-worship me-1"></i>
                  <?= e($row['nama_tempat']) ?>
                </p>

                <p style="font-size:.875rem;color:var(--tx2);min-height:72px;">
                  <?= e(substr(strip_tags($row['isi']), 0, 150)) ?>...
                </p>

                <div class="d-flex justify-content-between align-items-center mt-4">
                  <a 
                    href="<?= BASE_URL ?>/detail-informasi.php?id=<?= $row['id_informasi'] ?>" 
                    class="bgrd btn px-3 py-2"
                  >
                    Baca Selengkapnya
                  </a>

                  <a 
                    href="<?= BASE_URL ?>/detail-tempat.php?id=<?= $row['id_tempat'] ?>" 
                    style="color:var(--pur);font-size:.875rem;font-weight:600"
                  >
                    Tempat
                  </a>
                </div>

              </div>

            </div>
          </div>

        <?php endwhile; ?>
      <?php else : ?>

        <div class="col-12">
          <div class="gc p-5 text-center">
            <i class="fa-regular fa-newspaper mb-3" style="font-size:56px;color:var(--pur)"></i>
            <h5>Informasi tidak ditemukan</h5>
            <p style="color:var(--tx2)">
              Belum ada informasi yang sesuai dengan pencarian.
            </p>

            <a href="<?= BASE_URL ?>/informasi.php" class="boc btn px-3 py-2 mt-2">
              Reset Pencarian
            </a>
          </div>
        </div>

      <?php endif; ?>

    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>