<?php
require_once __DIR__ . '/../app/config/init.php';

$page_title = 'Detail Informasi';

$id = get('id');

$query = mysqli_query($conn, "
    SELECT 
        informasi_tempat_ibadah.*,
        tempat_ibadah.nama_tempat,
        tempat_ibadah.alamat,
        tempat_ibadah.id_tempat,
        jenis_ibadah.nama_jenis,
        jenis_ibadah.agama
    FROM informasi_tempat_ibadah
    JOIN tempat_ibadah 
        ON informasi_tempat_ibadah.id_tempat = tempat_ibadah.id_tempat
    LEFT JOIN jenis_ibadah 
        ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
    WHERE informasi_tempat_ibadah.id_informasi = '$id'
    AND informasi_tempat_ibadah.status = 'disetujui'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    redirect(BASE_URL . '/informasi.php');
}

$id_tempat = (int) $data['id_tempat'];

$informasi_lain = mysqli_query($conn, "
    SELECT *
    FROM informasi_tempat_ibadah
    WHERE status = 'disetujui'
    AND id_informasi != '{$data['id_informasi']}'
    ORDER BY id_informasi DESC
    LIMIT 5
");
?>

<?php require_once __DIR__ . '/../layouts/public/header.php'; ?>

<style>
  .detail-news-box {
    background: var(--bg2);
    border: 1px solid var(--bd);
    border-radius: 22px;
    padding: 26px;
  }

  .detail-news-img {
    width: 100%;
    max-height: 460px;
    object-fit: cover;
    border-radius: 22px;
  }

  .detail-news-empty {
    width: 100%;
    height: 360px;
    background: var(--bg3);
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .side-news-item {
    padding: 14px 0;
    border-bottom: 1px solid var(--bd);
  }

  .side-news-item:last-child {
    border-bottom: 0;
  }

  .meta-text {
    font-size: .85rem;
    color: var(--tx3);
  }
</style>

<?php require_once __DIR__ . '/../layouts/public/navbar.php'; ?>

<section class="sp" style="padding-top:140px;">
  <div class="container">

    <div class="mb-4">
      <a href="<?= BASE_URL ?>/informasi.php" class="boc btn px-3 py-2">
        <i class="fa-solid fa-arrow-left me-1"></i>
        Kembali
      </a>
    </div>

    <div class="row g-4">

      <div class="col-lg-8">

        <div class="detail-news-box mb-4">

          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="ftag">
              <?= e($data['tanggal'] ?? '-') ?>
            </span>

            <span class="ftag">
              <?= e($data['nama_tempat']) ?>
            </span>
          </div>

          <h1 class="stitle mb-3" style="font-size:clamp(2rem,4vw,3rem)">
            <?= e($data['judul']) ?>
          </h1>

          <p class="meta-text mb-4">
            <i class="fa-solid fa-place-of-worship me-1"></i>
            <?= e($data['nama_tempat']) ?>
            |
            <?= e($data['nama_jenis'] ?? '-') ?> - <?= e($data['agama'] ?? '-') ?>
          </p>

          <?php if (!empty($data['foto'])) : ?>
            <img 
              src="<?= BASE_URL ?>/../uploads/informasi/<?= e($data['foto']) ?>" 
              class="detail-news-img mb-4"
              alt="<?= e($data['judul']) ?>"
            >
          <?php else : ?>
            <div class="detail-news-empty mb-4">
              <i class="fa-regular fa-newspaper" style="font-size:80px;color:var(--pur)"></i>
            </div>
          <?php endif; ?>

          <div style="font-size:1rem;color:var(--tx2);line-height:1.9;">
            <?= nl2br(e($data['isi'])) ?>
          </div>

        </div>

      </div>

      <div class="col-lg-4">

        <div class="detail-news-box mb-4">
          <h5 class="mb-3">Tempat Ibadah</h5>

          <p class="mb-1 meta-text">Nama Tempat</p>
          <h6><?= e($data['nama_tempat']) ?></h6>

          <hr style="border-color:var(--bd)">

          <p class="mb-1 meta-text">Jenis / Agama</p>
          <h6><?= e($data['nama_jenis'] ?? '-') ?> - <?= e($data['agama'] ?? '-') ?></h6>

          <hr style="border-color:var(--bd)">

          <p class="mb-1 meta-text">Alamat</p>
          <p style="color:var(--tx2)">
            <?= e($data['alamat'] ?? '-') ?>
          </p>

          <a 
            href="<?= BASE_URL ?>/detail-tempat.php?id=<?= $data['id_tempat'] ?>" 
            class="bgrd btn w-100 py-2 mt-3"
          >
            Lihat Detail Tempat
          </a>
        </div>

        <div class="detail-news-box">
          <h5 class="mb-3">Informasi Lainnya</h5>

          <?php if (mysqli_num_rows($informasi_lain) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($informasi_lain)) : ?>

              <div class="side-news-item">
                <span class="ftag mb-2">
                  <?= e($row['tanggal'] ?? '-') ?>
                </span>

                <h6 class="mt-2 mb-2">
                  <?= e($row['judul']) ?>
                </h6>

                <a 
                  href="<?= BASE_URL ?>/detail-informasi.php?id=<?= $row['id_informasi'] ?>"
                  style="color:var(--pur);font-size:.875rem;font-weight:600"
                >
                  Baca Selengkapnya
                </a>
              </div>

            <?php endwhile; ?>
          <?php else : ?>

            <p style="color:var(--tx2)">
              Belum ada informasi lainnya.
            </p>

          <?php endif; ?>

        </div>

      </div>

    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../layouts/public/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/public/scripts.php'; ?>