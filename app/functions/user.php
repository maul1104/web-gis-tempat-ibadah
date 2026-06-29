<?php

function get_all_users()
{
    global $conn;

    $query = mysqli_query($conn, "
        SELECT users.*, tempat_ibadah.nama_tempat
        FROM users
        LEFT JOIN tempat_ibadah 
        ON users.id_tempat = tempat_ibadah.id_tempat
        ORDER BY users.id_user DESC
    ");

    return $query;
}

function get_user_by_id($id_user)
{
    global $conn;

    $id_user = (int) $id_user;

    return mysqli_query($conn, "
        SELECT * FROM users 
        WHERE id_user = $id_user
    ");
}

function get_user_by_username($username)
{
    global $conn;

    $username = mysqli_real_escape_string($conn, $username);

    return mysqli_query($conn, "
        SELECT * FROM users 
        WHERE username = '$username'
        LIMIT 1
    ");
}

function get_all_tempat_ibadah_dropdown()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT 
            id_tempat,
            nama_tempat
        FROM tempat_ibadah
        WHERE status = 'aktif'
        ORDER BY nama_tempat ASC
    ");
}