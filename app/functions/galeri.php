<?php

function get_galeri_by_tempat($id_tempat)
{
    global $conn;

    $id_tempat = (int) $id_tempat;

    return mysqli_query($conn, "
        SELECT * FROM galeri_tempat_ibadah
        WHERE id_tempat = $id_tempat
        ORDER BY id_galeri DESC
    ");
}

function get_galeri_admin()
{
    return get_galeri_by_tempat(user_tempat_id());
}