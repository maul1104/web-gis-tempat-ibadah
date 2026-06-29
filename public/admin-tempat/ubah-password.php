<?php
require_once __DIR__ . '/../../app/config/init.php';
require_once __DIR__ . '/../../app/middleware/role_admin_tempat.php';

csrf_verify();

$id_user = (int) user_id();

$password_lama = $_POST['password_lama'] ?? '';
$password_baru = $_POST['password_baru'] ?? '';
$konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

if ($password_lama == '' || $password_baru == '' || $konfirmasi_password == '') {
    set_flash('danger', 'Semua field password wajib diisi.');
    redirect('profil.php');
}

if ($password_baru !== $konfirmasi_password) {
    set_flash('danger', 'Konfirmasi password baru tidak sesuai.');
    redirect('profil.php');
}

$query = mysqli_query($conn, "
    SELECT password
    FROM users
    WHERE id_user = $id_user
");

$user = mysqli_fetch_assoc($query);

if (!$user) {
    set_flash('danger', 'Data user tidak ditemukan.');
    redirect(BASE_URL . '/auth/logout.php');
}

if (!password_verify($password_lama, $user['password'])) {
    set_flash('danger', 'Password lama salah.');
    redirect('profil.php');
}

$password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

mysqli_query($conn, "
    UPDATE users
    SET password = '$password_hash'
    WHERE id_user = $id_user
");

set_flash('success', 'Password berhasil diperbarui.');
redirect('profil.php');