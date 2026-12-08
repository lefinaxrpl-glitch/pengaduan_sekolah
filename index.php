
<?php

require_once 'config.php';

if (!sudah_login()) {
    redirect(base_url('login.php'));
}

$role = $_SESSION['role'] ?? '';

switch ($role) {

    case 'admin':
        redirect(base_url('admin/dashboard.php'));
        break;

    case 'petugas':
        redirect(base_url('petugas/dashboard.php'));
        break;

    case 'siswa':
        redirect(base_url('siswa/dashboard.php'));
        break;

    default:
        session_unset();
        session_destroy();
        redirect(base_url('login.php'));
        break;
}

