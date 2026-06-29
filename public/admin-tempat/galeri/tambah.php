<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$page_title = 'Tambah Foto Galeri';
$active = 'galeri';

$id_tempat = (int) user_tempat_id();

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify();

    $keterangan = input('keterangan');

    if (empty($_FILES['foto']['name'])) {
        set_flash('danger', 'Foto wajib diupload.');
        redirect('tambah.php');
    }

    $upload = upload_image(
        $_FILES['foto'],
        'galeri'
    );

    if (!$upload['status']) {

        set_flash(
            'danger',
            $upload['message']
        );

        redirect('tambah.php');
    }

    $foto = $upload['file_name'];

    $keterangan = mysqli_real_escape_string(
        $conn,
        $keterangan
    );

    $foto = mysqli_real_escape_string(
        $conn,
        $foto
    );

    $insert = mysqli_query($conn, "
        INSERT INTO galeri_tempat_ibadah
        (
            id_tempat,
            foto,
            keterangan
        )
        VALUES
        (
            $id_tempat,
            '$foto',
            '$keterangan'
        )
    ");

    if ($insert) {

        set_flash(
            'success',
            'Foto galeri berhasil ditambahkan.'
        );

        redirect('index.php');
    }

    set_flash(
        'danger',
        'Foto galeri gagal ditambahkan.'
    );

    redirect('tambah.php');
}
?>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/header.php'; ?>

<style>
.preview-image{
    width:100%;
    max-height:350px;
    object-fit:cover;
    border-radius:15px;
    border:2px dashed #dee2e6;
}

.preview-wrapper{
    display:none;
}
</style>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/sidebar.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/navbar.php'; ?>

<?php flash(); ?>

<div class="row">
    <div class="col-12">

        <div class="card">

            <div class="card-header pb-0">
                <h6>Tambah Foto Galeri</h6>
                <p class="text-sm mb-0">
                    Upload foto kegiatan atau dokumentasi tempat ibadah.
                </p>
            </div>

            <div class="card-body">

                <form
                    method="POST"
                    enctype="multipart/form-data">

                    <?= csrf_field(); ?>

                    <div class="row">

                        <div class="col-md-12">

                            <div class="mb-3">

                                <label class="form-label">
                                    Foto Galeri
                                </label>

                                <input
                                    type="file"
                                    name="foto"
                                    id="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png"
                                    required>

                                <small class="text-muted">
                                    Format yang diperbolehkan:
                                    JPG, JPEG, PNG
                                </small>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div
                                class="preview-wrapper mb-3"
                                id="previewWrapper">

                                <label class="form-label">
                                    Preview Foto
                                </label>

                                <img
                                    id="previewImage"
                                    class="preview-image"
                                    src=""
                                    alt="Preview">

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="mb-3">

                                <label class="form-label">
                                    Keterangan
                                </label>

                                <textarea
                                    name="keterangan"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Masukkan keterangan foto (opsional)"></textarea>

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

                            Simpan Foto

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

<script>
const fotoInput = document.getElementById('foto');
const previewImage = document.getElementById('previewImage');
const previewWrapper = document.getElementById('previewWrapper');

fotoInput.addEventListener('change', function(){

    const file = this.files[0];

    if(!file){
        previewWrapper.style.display = 'none';
        return;
    }

    const reader = new FileReader();

    reader.onload = function(e){

        previewImage.src = e.target.result;
        previewWrapper.style.display = 'block';

    };

    reader.readAsDataURL(file);

});
</script>

<?php require_once __DIR__ . '/../../../layouts/admin-tempat/footer.php'; ?>
<?php require_once __DIR__ . '/../../../layouts/admin-tempat/scripts.php'; ?>