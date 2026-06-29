<?php

function upload_image($file, $folder)
{
    if (!isset($file) || $file['error'] === 4) {
        return null;
    }

    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $max_size = 2 * 1024 * 1024;

    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];

    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        return [
            'status' => false,
            'message' => 'Format file harus jpg, jpeg, atau png.'
        ];
    }

    if ($file_size > $max_size) {
        return [
            'status' => false,
            'message' => 'Ukuran file maksimal 2MB.'
        ];
    }

    $new_name = uniqid('img_', true) . '.' . $ext;

    $target_dir = UPLOAD_PATH . $folder . '/';

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . $new_name;

    if (!move_uploaded_file($file_tmp, $target_file)) {
        return [
            'status' => false,
            'message' => 'Gagal upload file.'
        ];
    }

    return [
        'status' => true,
        'file_name' => $new_name
    ];
}