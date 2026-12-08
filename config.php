
<?php

// ======================================
// KONFIGURASI DATABASE
// ======================================

$host = 'localhost';
$dbname = 'db_pengaduan_sekolah';
$username = 'root';
$password = '';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    die("Koneksi database gagal: " . $e->getMessage());

}


// ======================================
// KONFIGURASI SESSION
// ======================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ======================================
// KONFIGURASI WEBSITE
// ======================================

define('BASE_URL', '/pengaduan_sekolah');


// ======================================
// FUNGSI URL
// ======================================

function base_url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}


// ======================================
// FUNGSI REDIRECT
// ======================================

function redirect($url)
{
    header("Location: " . $url);
    exit;
}


// ======================================
// FUNGSI MENGAMANKAN OUTPUT
// ======================================

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}


// ======================================
// CEK STATUS LOGIN
// ======================================

function sudah_login()
{
    return isset($_SESSION['id_user']);
}


// ======================================
// CEK LOGIN
// ======================================

function wajib_login()
{
    if (!sudah_login()) {
        redirect(base_url('login.php'));
    }
}


// ======================================
// CEK HAK AKSES ROLE
// ======================================

function wajib_role($role)
{
    wajib_login();

    if (($_SESSION['role'] ?? '') !== $role) {
        redirect(base_url('index.php'));
    }
}


// ======================================
// FUNGSI NOTIFIKASI
// ======================================

function set_flash($jenis, $pesan)
{
    $_SESSION['flash'] = [
        'jenis' => $jenis,
        'pesan' => $pesan
    ];
}

function tampil_flash()
{
    if (isset($_SESSION['flash'])) {

        $flash = $_SESSION['flash'];

        unset($_SESSION['flash']);

        return $flash;
    }

    return null;
}

?>
