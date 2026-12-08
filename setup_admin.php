
<?php

require_once 'config.php';

try {

    // Cek apakah admin sudah tersedia
    $cek = $pdo->prepare(
        "SELECT id_user FROM users WHERE username = ?"
    );

    $cek->execute(['admin']);

    if ($cek->fetch()) {

        echo "Akun admin sudah tersedia.";

    } else {

        // Password admin
        $password = password_hash(
            'Admin123!',
            PASSWORD_DEFAULT
        );

        // Simpan akun admin
        $sql = "INSERT INTO users
                (nama, username, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'Administrator',
            'admin',
            $password,
            'admin'
        ]);

        echo "<h2>Akun Admin Berhasil Dibuat!</h2>";
        echo "Username: admin<br>";
        echo "Password: Admin123!<br>";
        echo "Role: admin";
    }

} catch (PDOException $e) {

    echo "Terjadi kesalahan: " . e($e->getMessage());

}

?>
