<?php
require_once __DIR__ . '/../../../app/config/init.php';
require_once __DIR__ . '/../../../app/middleware/role_super_admin.php';

$id = get('id');

$query = get_user_by_id($id);
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('danger', 'Data admin tidak ditemukan.');
    redirect('index.php');
}

$id = (int) $id;

if ($id == user_id()) {
    set_flash('danger', 'Akun yang sedang login tidak dapat dihapus.');
    redirect('index.php');
}

mysqli_query($conn, "
    DELETE FROM users
    WHERE id_user = $id
");

set_flash('success', 'Data admin berhasil dihapus.');
redirect('index.php');