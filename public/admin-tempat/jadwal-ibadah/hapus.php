<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_admin_tempat.php';

$id_tempat = (int) user_tempat_id();
$id = get('id');

$query = mysqli_query($conn, "
    SELECT id_jadwal
    FROM jadwal_ibadah
    WHERE id_jadwal = '$id'
    AND id_tempat = $id_tempat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data jadwal ibadah tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

mysqli_query($conn, "
    DELETE FROM jadwal_ibadah
    WHERE id_jadwal = $id
    AND id_tempat = $id_tempat
");

set_flash('success', 'Jadwal ibadah berhasil dihapus.');
redirect('index.php');