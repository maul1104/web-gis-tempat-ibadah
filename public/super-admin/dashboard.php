<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/role_super_admin.php';

$page_title = 'Dashboard';
$active = 'dashboard';

$jumlah_tempat = mysqli_num_rows(get_all_tempat_ibadah());
$jumlah_jenis = mysqli_num_rows(get_all_jenis_ibadah());
$jumlah_admin = mysqli_num_rows(get_all_users());
$jumlah_informasi = mysqli_num_rows(get_all_informasi());

$tempat_ibadah = get_tempat_ibadah_aktif();

$chart_query = mysqli_query($conn, "
    SELECT jenis_ibadah.nama_jenis, COUNT(tempat_ibadah.id_tempat) AS total
    FROM jenis_ibadah
    LEFT JOIN tempat_ibadah ON jenis_ibadah.id_jenis = tempat_ibadah.id_jenis
    GROUP BY jenis_ibadah.id_jenis
");

$chart_label = [];
$chart_total = [];

while ($row = mysqli_fetch_assoc($chart_query)) {
    $chart_label[] = $row['nama_jenis'];
    $chart_total[] = $row['total'];
}
?>

<?php require_once __DIR__ . '/../../layouts/super-admin/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/super-admin/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../layouts/super-admin/navbar.php'; ?>

<div class="row">

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Total Tempat Ibadah</p>
        <h5 class="font-weight-bolder mb-0"><?= $jumlah_tempat ?></h5>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Jenis Ibadah</p>
        <h5 class="font-weight-bolder mb-0"><?= $jumlah_jenis ?></h5>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Admin Tempat</p>
        <h5 class="font-weight-bolder mb-0"><?= $jumlah_admin ?></h5>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card">
      <div class="card-body p-3">
        <p class="text-sm mb-0 font-weight-bold">Informasi</p>
        <h5 class="font-weight-bolder mb-0"><?= $jumlah_informasi ?></h5>
      </div>
    </div>
  </div>

</div>

<div class="row mt-4">

  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Peta Persebaran Tempat Ibadah</h6>
        <p class="text-sm mb-0">Layer peta menggunakan Google Hybrid</p>
      </div>
      <div class="card-body">
        <div id="map-dashboard"></div>
      </div>
    </div>
  </div>

  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Grafik Jenis Tempat Ibadah</h6>
        <p class="text-sm mb-0">Jumlah tempat ibadah berdasarkan jenis</p>
      </div>
      <div class="card-body">
        <canvas id="chartJenis" height="110"></canvas>
      </div>
    </div>
  </div>

</div>

<div class="row mt-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header pb-0">
        <h6>Data Tempat Ibadah Terbaru</h6>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th>Nama Tempat</th>
                <th>Jenis</th>
                <th>Distrik</th>
                <th>Kelurahan</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $data_table = get_all_tempat_ibadah();
              while ($row = mysqli_fetch_assoc($data_table)) :
              ?>
                <tr>
                  <td><?= e($row['nama_tempat']) ?></td>
                  <td><?= e($row['nama_jenis']) ?></td>
                  <td><?= e($row['nama_distrik']) ?></td>
                  <td><?= e($row['nama_kelurahan']) ?></td>
                  <td>
                    <span class="badge bg-gradient-success">
                      <?= e($row['status']) ?>
                    </span>
                  </td>
                </tr>
              <?php endwhile; ?>

              <?php if (mysqli_num_rows($data_table) == 0) : ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">
                    Data tempat ibadah belum tersedia.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const map = L.map('map-dashboard').setView([-8.4932, 140.4018], 13);

const hybrid = L.tileLayer(
  'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
  {
    maxZoom: 20,
    attribution: 'Google Hybrid'
  }
);

hybrid.addTo(map);

const ctx = document.getElementById('chartJenis');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Masjid', 'Gereja'],
        datasets: [{
            data: [10, 5]
        }]
    }
});

</script>

<?php require_once __DIR__ . '/../../layouts/super-admin/footer.php'; ?>
<?php require_once __DIR__ . '/../../layouts/super-admin/scripts.php'; ?>