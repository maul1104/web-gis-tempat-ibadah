<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$id_tempat = (int) user_tempat_id();
$id = get('id');

if (!$id_tempat) {
    set_flash('danger', 'Akun admin belum terhubung dengan tempat ibadah.');
    redirect(BASE_URL . '/auth/logout.php');
}

$query = mysqli_query($conn, "
    SELECT *
    FROM galeri_tempat_ibadah
    WHERE id_galeri = '$id'
    AND id_tempat = $id_tempat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data galeri tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

if (!empty($data['foto'])) {
    $file_foto = UPLOAD_PATH . 'galeri/' . $data['foto'];

    if (file_exists($file_foto)) {
        unlink($file_foto);
    }
}

mysqli_query($conn, "
    DELETE FROM galeri_tempat_ibadah
    WHERE id_galeri = $id
    AND id_tempat = $id_tempat
");

set_flash('success', 'Foto galeri berhasil dihapus.');
redirect('index.php');