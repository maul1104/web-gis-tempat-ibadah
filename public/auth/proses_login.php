<?php
require_once __DIR__ . '/../../app/config/init.php';

csrf_verify();

$username = input('username');
$password = $_POST['password'] ?? '';

$query = get_user_by_username($username);
$user = mysqli_fetch_assoc($query);

if (!$user) {
    set_flash('danger', 'Username tidak ditemukan.');
    redirect(BASE_URL . '/auth/login.php');
}

if ($user['status'] !== 'aktif') {
    set_flash('danger', 'Akun Anda sedang nonaktif.');
    redirect(BASE_URL . '/auth/login.php');
}

if (!password_verify($password, $user['password'])) {
    set_flash('danger', 'Password salah.');
    redirect(BASE_URL . '/auth/login.php');
}

session_regenerate_id(true);

$_SESSION['login'] = true;
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
$_SESSION['id_tempat'] = $user['id_tempat'];

if ($user['role'] === 'super_admin') {
    redirect(BASE_URL . '/super-admin/dashboard.php');
}

if ($user['role'] === 'admin_tempat') {
    redirect(BASE_URL . '/admin-tempat/dashboard.php');
}

set_flash('danger', 'Role pengguna tidak valid.');
redirect(BASE_URL . '/auth/login.php');