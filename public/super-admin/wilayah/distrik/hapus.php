<?php
require_once __DIR__ . '/../../../../app/config/init.php';
require_once __DIR__ . '/../../../../app/middleware/role_super_admin.php';

$id = get('id');

$query = mysqli_query($conn, "SELECT * FROM distrik WHERE id_distrik = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data distrik tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

$cek_kelurahan = mysqli_query($conn, "
    SELECT id_kelurahan 
    FROM kelurahan 
    WHERE id_distrik = $id
");

if (mysqli_num_rows($cek_kelurahan) > 0) {
    set_flash('danger', 'Distrik tidak dapat dihapus karena masih memiliki data kelurahan.');
    redirect('index.php');
}

$cek_tempat = mysqli_query($conn, "
    SELECT id_tempat 
    FROM tempat_ibadah 
    WHERE id_distrik = $id
");

if (mysqli_num_rows($cek_tempat) > 0) {
    set_flash('danger', 'Distrik tidak dapat dihapus karena masih digunakan oleh data tempat ibadah.');
    redirect('index.php');
}

mysqli_query($conn, "
    DELETE FROM distrik 
    WHERE id_distrik = $id
");

set_flash('success', 'Data distrik berhasil dihapus.');
redirect('index.php');