<?php

function get_all_jadwal_ibadah()
{
    global $conn;

    return mysqli_query($conn, "
        SELECT jadwal_ibadah.*, tempat_ibadah.nama_tempat
        FROM jadwal_ibadah
        JOIN tempat_ibadah 
        ON jadwal_ibadah.id_tempat = tempat_ibadah.id_tempat
        ORDER BY jadwal_ibadah.id_jadwal DESC
    ");
}

function get_jadwal_by_tempat($id_tempat)
{
    global $conn;

    $id_tempat = (int) $id_tempat;

    return mysqli_query($conn, "
        SELECT * FROM jadwal_ibadah
        WHERE id_tempat = $id_tempat
        AND status = 'aktif'
        ORDER BY 
            FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'),
            jam_mulai ASC
    ");
}

function get_jadwal_admin()
{
    return get_jadwal_by_tempat(user_tempat_id());
}