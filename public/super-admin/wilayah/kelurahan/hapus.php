<?php
require_once __DIR__ . '/../../../../app/config/init.php';
require_once __DIR__ . '/../../../../app/middleware/role_super_admin.php';

$id = get('id');

$query = mysqli_query($conn, "SELECT * FROM kelurahan WHERE id_kelurahan = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data kelurahan / kampung tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

$cek_tempat = mysqli_query($conn, "
    SELECT id_tempat 
    FROM tempat_ibadah 
    WHERE id_kelurahan = $id
");

if (mysqli_num_rows($cek_tempat) > 0) {
    set_flash('danger', 'Kelurahan tidak dapat dihapus karena masih digunakan oleh data tempat ibadah.');
    redirect('index.php');
}

mysqli_query($conn, "
    DELETE FROM kelurahan 
    WHERE id_kelurahan = $id
");

set_flash('success', 'Data kelurahan / kampung berhasil dihapus.');
redirect('index.php');