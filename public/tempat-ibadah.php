<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'Tempat Ibadah';

$keyword = $_GET['keyword'] ?? '';
$agama = $_GET['agama'] ?? '';
$jenis = $_GET['jenis'] ?? '';

$where = "WHERE tempat_ibadah.status = 'aktif'";

if ($keyword != '') {
    $keyword_safe = mysqli_real_escape_string($conn, $keyword);
    $where .= " AND (
        tempat_ibadah.nama_tempat LIKE '%$keyword_safe%' 
        OR tempat_ibadah.alamat LIKE '%$keyword_safe%'
        OR distrik.nama_distrik LIKE '%$keyword_safe%'
        OR kelurahan.nama_kelurahan LIKE '%$keyword_safe%'
    )";
}

if ($agama != '') {
    $agama_safe = mysqli_real_escape_string($conn, $agama);
    $where .= " AND jenis_ibadah.agama = '$agama_safe'";
}

if ($jenis != '') {
    $jenis_safe = mysqli_real_escape_string($conn, $jenis);
    $where .= " AND jenis_ibadah.nama_jenis = '$jenis_safe'";
}

$data_tempat = mysqli_query($conn, "
    SELECT 
        tempat_ibadah.*,
        jenis_ibadah.nama_jenis,
        jenis_ibadah.agama,
        distrik.nama_distrik,
        kelurahan.nama_kelurahan
    FROM tempat_ibadah
    LEFT JOIN jenis_ibadah ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
    LEFT JOIN distrik ON tempat_ibadah.id_distrik = distrik.id_distrik
    LEFT JOIN kelurahan ON tempat_ibadah.id_kelurahan = kelurahan.id_kelurahan
    $where
    ORDER BY tempat_ibadah.id_tempat DESC
");

$data_jenis = get_all_jenis_ibadah();
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>

<style>
  .portal-card {
    background: var(--bg2);
    border: 1px solid var(--bd);
    border-radius: 22px;
    overflow: hidden;
    height: 100%;
    transition: .3s;
  }

  .portal-card:hover {
    transform: translateY(-6px);
    border-color: rgba(139,92,246,.45);
  }

  .portal-img {
    width: 100%;
    height: 230px;
    object-fit: cover;
  }

  .portal-img-empty {
    width: 100%;
    height: 230px;
    background: var(--bg3);
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .portal-meta {
    font-size: .78rem;
    color: var(--tx3);
  }

  .filter-box {
    background: var(--bg3);
    border: 1px solid var(--bd);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 30px;
  }
</style>

<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section class="sp" style="padding-top:140px;">
  <div class="container">

    <div class="text-center mb-5 rv">
      <span class="slbl">Tempat Ibadah</span>
      <h2 class="stitle">
        Daftar <span class="gt">Tempat Ibadah</span>
      </h2>
      <p class="ssub mx-auto">
        Temukan informasi tempat ibadah di Kota Merauke berdasarkan agama, jenis, dan wilayah.
      </p>
    </div>

    <div class="filter-box rv">
      <form method="GET">
        <div class="row g-3 align-items-end">

          <div class="col-md-4">
            <label class="form-label">Cari Tempat Ibadah</label>
            <input 
              type="text" 
              name="keyword" 
              class="form-control"
              placeholder="Cari nama, alamat, distrik..."
              value="<?= e($keyword) ?>"
            >
          </div>

          <div class="col-md-3">
            <label class="form-label">Agama</label>
            <select name="agama" class="form-control">
              <option value="">Semua Agama</option>
              <?php
              $agama_list = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
              foreach ($agama_list as $a) :
              ?>
                <option value="<?= e($a) ?>" <?= $agama == $a ? 'selected' : '' ?>>
                  <?= e($a) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Jenis</label>
            <select name="jenis" class="form-control">
              <option value="">Semua Jenis</option>
              <?php while ($j = mysqli_fetch_assoc($data_jenis)) : ?>
                <option value="<?= e($j['nama_jenis']) ?>" <?= $jenis == $j['nama_jenis'] ? 'selected' : '' ?>>
                  <?= e($j['nama_jenis']) ?>
                </option>
              <?php endwhile; ?>
            </select>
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

      <?php if (mysqli_num_rows($data_tempat) > 0) : ?>
        <?php while ($row = mysqli_fetch_assoc($data_tempat)) : ?>

          <div class="col-lg-4 col-md-6 rv">
            <div class="portal-card">

              <?php if (!empty($row['foto'])) : ?>
                <img 
                  src="<?= BASE_URL ?>/../uploads/tempat-ibadah/<?= e($row['foto']) ?>" 
                  class="portal-img"
                  alt="<?= e($row['nama_tempat']) ?>"
                >
              <?php else : ?>
                <div class="portal-img-empty">
                  <i class="fa-solid fa-place-of-worship" style="font-size:60px;color:var(--pur)"></i>
                </div>
              <?php endif; ?>

              <div class="p-4">

                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="ftag"><?= e($row['agama'] ?? '-') ?></span>
                  <span class="ftag"><?= e($row['nama_jenis'] ?? '-') ?></span>
                </div>

                <h3 class="fs-5 fw-semibold mb-2">
                  <?= e($row['nama_tempat']) ?>
                </h3>

                <p class="portal-meta mb-2">
                  <i class="fa-solid fa-location-dot me-1"></i>
                  <?= e($row['nama_distrik'] ?? '-') ?>, <?= e($row['nama_kelurahan'] ?? '-') ?>
                </p>

                <p style="font-size:.875rem;color:var(--tx2);min-height:48px;">
                  <?= e(substr(strip_tags($row['alamat'] ?? '-'), 0, 100)) ?>
                </p>

                <div class="d-flex justify-content-between align-items-center mt-4">
                  <a 
                    href="<?= BASE_URL ?>/detail-tempat.php?id=<?= $row['id_tempat'] ?>" 
                    class="bgrd btn px-3 py-2"
                  >
                    Detail
                  </a>

                  <a 
                    href="<?= BASE_URL ?>/peta.php" 
                    style="color:var(--pur);font-size:.875rem;font-weight:600"
                  >
                    Lihat Peta
                  </a>
                </div>

              </div>

            </div>
          </div>

        <?php endwhile; ?>
      <?php else : ?>

        <div class="col-12">
          <div class="gc p-5 text-center">
            <i class="fa-solid fa-place-of-worship mb-3" style="font-size:56px;color:var(--pur)"></i>
            <h5>Data tidak ditemukan</h5>
            <p style="color:var(--tx2)">
              Tidak ada tempat ibadah yang sesuai dengan pencarian.
            </p>
          </div>
        </div>

      <?php endif; ?>

    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>