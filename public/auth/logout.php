<?php
require_once __DIR__ . '/../../app/config/init.php';

session_unset();
session_destroy();

redirect(BASE_URL . '/auth/login.php');