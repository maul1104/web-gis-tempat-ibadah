<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$id_tempat = (int) user_tempat_id();
$id = get('id');

$query = mysqli_query($conn, "
    SELECT *
    FROM informasi_tempat_ibadah
    WHERE id_informasi = '$id'
    AND id_tempat = $id_tempat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data informasi tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

if (!empty($data['foto'])) {
    $file_foto = UPLOAD_PATH . 'informasi/' . $data['foto'];

    if (file_exists($file_foto)) {
        unlink($file_foto);
    }
}

mysqli_query($conn, "
    DELETE FROM informasi_tempat_ibadah
    WHERE id_informasi = $id
    AND id_tempat = $id_tempat
");

set_flash('success', 'Informasi berhasil dihapus.');
redirect('index.php');