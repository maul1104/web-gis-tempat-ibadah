<?php

function get_all_distrik()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT * FROM distrik
        ORDER BY nama_distrik ASC
    ");
}

function get_all_kelurahan()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT kelurahan.*, distrik.nama_distrik
        FROM kelurahan
        JOIN distrik ON kelurahan.id_distrik = distrik.id_distrik
        ORDER BY distrik.nama_distrik ASC, kelurahan.nama_kelurahan ASC
    ");
}

function get_kelurahan_by_distrik($id_distrik)
{
    global $conn;

    $id_distrik = (int) $id_distrik;

    return mysqli_query($conn, "
        SELECT * FROM kelurahan
        WHERE id_distrik = $id_distrik
        ORDER BY nama_kelurahan ASC
    ");
}