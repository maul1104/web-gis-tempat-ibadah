<?php

function get_all_tempat_ibadah()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT 
            tempat_ibadah.*,
            jenis_ibadah.nama_jenis,
            jenis_ibadah.agama,
            distrik.nama_distrik,
            kelurahan.nama_kelurahan
        FROM tempat_ibadah
        LEFT JOIN jenis_ibadah 
            ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
        LEFT JOIN distrik 
            ON tempat_ibadah.id_distrik = distrik.id_distrik
        LEFT JOIN kelurahan 
            ON tempat_ibadah.id_kelurahan = kelurahan.id_kelurahan
        ORDER BY tempat_ibadah.id_tempat DESC
    ");
}

function get_tempat_ibadah_aktif()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT 
            tempat_ibadah.*,
            jenis_ibadah.nama_jenis,
            jenis_ibadah.agama,
            distrik.nama_distrik,
            kelurahan.nama_kelurahan
        FROM tempat_ibadah
        LEFT JOIN jenis_ibadah 
            ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
        LEFT JOIN distrik 
            ON tempat_ibadah.id_distrik = distrik.id_distrik
        LEFT JOIN kelurahan 
            ON tempat_ibadah.id_kelurahan = kelurahan.id_kelurahan
        WHERE tempat_ibadah.status = 'aktif'
        ORDER BY tempat_ibadah.nama_tempat ASC
    ");
}

function get_tempat_ibadah_by_id($id_tempat)
{
    global $conn;

    $id_tempat = (int) $id_tempat;

    return mysqli_query($conn, "
        SELECT 
            tempat_ibadah.*,
            jenis_ibadah.nama_jenis,
            jenis_ibadah.agama,
            distrik.nama_distrik,
            kelurahan.nama_kelurahan
        FROM tempat_ibadah
        LEFT JOIN jenis_ibadah 
            ON tempat_ibadah.id_jenis = jenis_ibadah.id_jenis
        LEFT JOIN distrik 
            ON tempat_ibadah.id_distrik = distrik.id_distrik
        LEFT JOIN kelurahan 
            ON tempat_ibadah.id_kelurahan = kelurahan.id_kelurahan
        WHERE tempat_ibadah.id_tempat = $id_tempat
    ");
}

function get_tempat_by_admin()
{
    global $conn;

    $id_tempat = (int) user_tempat_id();

    return get_tempat_ibadah_by_id($id_tempat);
}