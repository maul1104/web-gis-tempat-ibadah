<?php

function is_login()
{
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

function user_id()
{
    return $_SESSION['id_user'] ?? null;
}

function user_role()
{
    return $_SESSION['role'] ?? null;
}

function user_name()
{
    return $_SESSION['nama'] ?? null;
}

function user_tempat_id()
{
    return $_SESSION['id_tempat'] ?? null;
}

function check_login()
{
    if (!is_login()) {
        redirect(BASE_URL . '/auth/login.php');
    }
}

function check_role($role)
{
    check_login();

    if (user_role() !== $role) {
        die('Akses ditolak.');
    }
}

function is_super_admin()
{
    return user_role() === 'super_admin';
}

function is_admin_tempat()
{
    return user_role() === 'admin_tempat';
}