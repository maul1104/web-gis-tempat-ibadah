<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$id = get('id');

$query = get_jenis_ibadah_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

$cek = mysqli_query($conn, "
    SELECT id_tempat 
    FROM tempat_ibadah 
    WHERE id_jenis = $id
");

if (mysqli_num_rows($cek) > 0) {
    set_flash('danger', 'Data tidak dapat dihapus karena masih digunakan oleh tempat ibadah.');
    redirect('index.php');
}

mysqli_query($conn, "
    DELETE FROM jenis_ibadah 
    WHERE id_jenis = $id
");

set_flash('success', 'Data jenis ibadah berhasil dihapus.');
redirect('index.php');