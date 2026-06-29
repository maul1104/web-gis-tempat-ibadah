<?php

function get_all_informasi()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT informasi_tempat_ibadah.*, tempat_ibadah.nama_tempat
        FROM informasi_tempat_ibadah
        JOIN tempat_ibadah 
        ON informasi_tempat_ibadah.id_tempat = tempat_ibadah.id_tempat
        ORDER BY informasi_tempat_ibadah.id_informasi DESC
    ");
}

function get_informasi_disetujui()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT informasi_tempat_ibadah.*, tempat_ibadah.nama_tempat
        FROM informasi_tempat_ibadah
        JOIN tempat_ibadah 
        ON informasi_tempat_ibadah.id_tempat = tempat_ibadah.id_tempat
        WHERE informasi_tempat_ibadah.status = 'disetujui'
        ORDER BY informasi_tempat_ibadah.tanggal DESC
    ");
}

function get_informasi_by_tempat($id_tempat)
{
    global $conn;

    $id_tempat = (int) $id_tempat;

    return mysqli_query($conn, "
        SELECT * FROM informasi_tempat_ibadah
        WHERE id_tempat = $id_tempat
        ORDER BY id_informasi DESC
    ");
}

function get_informasi_admin()
{
    return get_informasi_by_tempat(user_tempat_id());
}