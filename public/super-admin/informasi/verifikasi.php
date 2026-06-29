<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$id = get('id');
$status = get('status');

$allowed_status = ['disetujui', 'ditolak'];

if (!in_array($status, $allowed_status)) {
    set_flash('danger', 'Status verifikasi tidak valid.');
    redirect('index.php');
}

$query = mysqli_query($conn, "
    SELECT id_informasi 
    FROM informasi_tempat_ibadah 
    WHERE id_informasi = '$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data informasi tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;
$status = mysqli_real_escape_string($conn, $status);

mysqli_query($conn, "
    UPDATE informasi_tempat_ibadah
    SET status = '$status'
    WHERE id_informasi = $id
");

if ($status === 'disetujui') {
    set_flash('success', 'Informasi berhasil disetujui.');
} else {
    set_flash('success', 'Informasi berhasil ditolak.');
}

redirect('index.php');