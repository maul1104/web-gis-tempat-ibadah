<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Tambah Jadwal Ibadah';
$active = 'jadwal';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify();

    $nama_jadwal = input('nama_jadwal');
    $hari = input('hari');
    $tanggal = input('tanggal');
    $jam_mulai = input('jam_mulai');
    $jam_selesai = input('jam_selesai');
    $keterangan = input('keterangan');
    $status = input('status');

    if (
        empty($nama_jadwal) ||
        empty($jam_mulai)
    ) {
        set_flash('danger', 'Nama jadwal dan jam mulai wajib diisi.');
        redirect('tambah.php');
    }

    $nama_jadwal = mysqli_real_escape_string($conn, $nama_jadwal);
    $hari = mysqli_real_escape_string($conn, $hari);
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    $jam_mulai = mysqli_real_escape_string($conn, $jam_mulai);
    $jam_selesai = mysqli_real_escape_string($conn, $jam_selesai);
    $keterangan = mysqli_real_escape_string($conn, $keterangan);
    $status = mysqli_real_escape_string($conn, $status);

    $tanggal_sql = !empty($tanggal)
        ? "'$tanggal'"
        : "NULL";

    $insert = mysqli_query($conn, "
        INSERT INTO jadwal_ibadah
        (
            id_tempat,
            nama_jadwal,
            hari,
            tanggal,
            jam_mulai,
            jam_selesai,
            keterangan,
            status
        )
        VALUES
        (
            $id_tempat,
            '$nama_jadwal',
            '$hari',
            $tanggal_sql,
            '$jam_mulai',
            '$jam_selesai',
            '$keterangan',
            '$status'
        )
    ");

    if ($insert) {

        set_flash(
            'success',
            'Jadwal ibadah berhasil ditambahkan.'
        );

        redirect('index.php');
    }

    set_flash(
        'danger',
        'Jadwal ibadah gagal ditambahkan.'
    );

    redirect('tambah.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
    <div class="col-12">

        <div class="card">

            <div class="card-header pb-0">
                <h6>Tambah Jadwal Ibadah</h6>
                <p class="text-sm mb-0">
                    Tambahkan jadwal ibadah untuk tempat ibadah yang Anda kelola.
                </p>
            </div>

            <div class="card-body">

                <form method="POST">

                    <?= csrf_field(); ?>

                    <div class="row">

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Jadwal
                                </label>

                                <input
                                    type="text"
                                    name="nama_jadwal"
                                    class="form-control"
                                    placeholder="Contoh: Ibadah Minggu Pagi"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="form-control">

                                    <option value="aktif">
                                        Aktif
                                    </option>

                                    <option value="nonaktif">
                                        Nonaktif
                                    </option>

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">
                                    Hari
                                </label>

                                <select
                                    name="hari"
                                    class="form-control">

                                    <option value="">
                                        -- Pilih Hari --
                                    </option>

                                    <option>Senin</option>
                                    <option>Selasa</option>
                                    <option>Rabu</option>
                                    <option>Kamis</option>
                                    <option>Jumat</option>
                                    <option>Sabtu</option>
                                    <option>Minggu</option>

                                </select>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">
                                    Tanggal Khusus
                                </label>

                                <input
                                    type="date"
                                    name="tanggal"
                                    class="form-control">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">
                                    Jam Mulai
                                </label>

                                <input
                                    type="time"
                                    name="jam_mulai"
                                    class="form-control"
                                    required>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">
                                    Jam Selesai
                                </label>

                                <input
                                    type="time"
                                    name="jam_selesai"
                                    class="form-control">
                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="mb-3">
                                <label class="form-label">
                                    Keterangan
                                </label>

                                <textarea
                                    name="keterangan"
                                    rows="5"
                                    class="form-control"
                                    placeholder="Masukkan keterangan jadwal ibadah"></textarea>
                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a
                            href="index.php"
                            class="btn btn-light mb-0">

                            Kembali

                        </a>

                        <button
                            type="submit"
                            class="btn bg-gradient-info mb-0">

                            Simpan Jadwal

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>