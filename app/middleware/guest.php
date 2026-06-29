<?php

if (is_login()) {
    if (user_role() === 'super_admin') {
        redirect(BASE_URL . '/super-admin/dashboard.php');
    }

    if (user_role() === 'admin_tempat') {
        redirect(BASE_URL . '/admin-tempat/dashboard.php');
    }
}