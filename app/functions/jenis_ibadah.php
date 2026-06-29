<?php

function get_all_jenis_ibadah()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT * FROM jenis_ibadah
        ORDER BY nama_jenis ASC
    ");
}

function get_jenis_ibadah_by_id($id_jenis)
{
    global $conn;

    $id_jenis = (int) $id_jenis;

    return mysqli_query($conn, "
        SELECT * FROM jenis_ibadah
        WHERE id_jenis = $id_jenis
    ");
}