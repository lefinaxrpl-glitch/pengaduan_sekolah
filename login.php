
<?php
require_once 'config.php';

// Jika sudah login, arahkan ke dashboard
if (sudah_login()) {
    redirect(base_url('index.php'));
}

// Token keamanan
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $error = 'Permintaan tidak valid. Silakan coba kembali.';
    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {

            $error = 'Username dan password wajib diisi.';

        } else {

            $stmt = $pdo->prepare(
                "SELECT * FROM users WHERE username = ? LIMIT 1"
            );

            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                redirect(base_url('index.php'));

            } else {
                $error = 'Username atau password salah.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Pengaduan Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #F7F5F2;
            font-family: 'Segoe UI', sans-serif;
            color: #292929;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #FFFFFF;
            border: 1px solid #EAE6E1;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(50, 35, 30, 0.07);
        }

        /* BAGIAN FOTO SEKOLAH */

        .login-banner {
            position: relative;

            background:
                linear-gradient(
                    180deg,
                    rgba(35, 24, 25, 0.20),
                    rgba(35, 24, 25, 0.85)
                ),
                url('assets/sekolah.jpg');

            background-size: cover;
            background-position: center;
            padding: 45px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: #8B3044;
            border-radius: 11px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 21px;
        }

        .brand-name {
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.5px;
        }

        .brand-name span {
            color: #F1B6C0;
        }

        .banner-content {
            max-width: 380px;
        }

        .banner-content .small-title {
            color: #F1B6C0;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .banner-content h1 {
            font-size: 37px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 17px;
        }

        .banner-content p {
            color: #E5DEDE;
            font-size: 14px;
            line-height: 1.8;
        }

        .banner-footer {
            color: #D8CCCC;
            font-size: 12px;
        }

        /* FORM LOGIN */

        .login-content {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .welcome {
            color: #8B3044;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #292929;
        }

        .form-heading p {
            font-size: 13px;
            color: #99918B;
            margin: 0;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #49433F;
            margin-bottom: 9px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 23px;
        }

        .input-group-custom > i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #A49B95;
            font-size: 17px;
            z-index: 5;
        }

        .form-control {
            height: 49px;
            padding-left: 45px;
            padding-right: 45px;
            border: 1px solid #E6E1DC;
            background: #FCFBFA;
            color: #292929;
            border-radius: 9px !important;
            font-size: 13px;
        }

        .form-control:focus {
            background: #FFFFFF;
            border-color: #9B4558;
            box-shadow: 0 0 0 3px rgba(139, 48, 68, 0.08);
        }

        .form-control::placeholder {
            color: #B5ADA7;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #99918B;
            z-index: 5;
            cursor: pointer;
        }

        .btn-login {
            height: 49px;
            width: 100%;
            background: #8B3044;
            border: none;
            border-radius: 9px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            transition: .2s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #702638;
            color: white;
        }

        .alert {
            border-radius: 9px;
            font-size: 13px;
        }

        .login-note {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #EEEAE6;
            color: #A49B95;
            font-size: 11px;
            text-align: center;
        }

        .login-note i {
            color: #8B3044;
            margin-right: 5px;
        }

        /* RESPONSIVE */

        @media(max-width: 800px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .login-banner {
                min-height: 260px;
                padding: 30px;
            }

            .banner-content h1 {
                font-size: 27px;
            }

            .banner-footer {
                display: none;
            }

            .login-content {
                padding: 40px 30px;
            }
        }

        @media(max-width: 480px) {
            body {
                padding: 12px;
            }

            .login-banner {
                min-height: 220px;
            }

            .login-content {
                padding: 35px 23px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- BAGIAN KIRI -->
    <div class="login-banner">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-building"></i>
            </div>

            <div class="brand-name">
                PENGADUAN <span>SEKOLAH</span>
            </div>
        </div>

        <div class="banner-content">

            <div class="small-title">
                School Complaint System
            </div>

            <h1>
                SMK PGRI 2<br>
                PONOROGO
            </h1>

            <p>
                Suara Anda, Perubahan Kita.
                Sampaikan aspirasi, keluhan, dan laporan
                mengenai lingkungan sekolah melalui
                sistem pengaduan yang mudah dan terorganisir.
            </p>

        </div>

        <div class="banner-footer">
            &copy; <?php echo date('Y'); ?> SMK PGRI 2 Ponorogo
        </div>

    </div>


    <!-- BAGIAN KANAN -->
    <div class="login-content">

        <div class="form-heading">

            <div class="welcome">
                Selamat Datang
            </div>

            <h2>Masuk ke Akun</h2>

            <p>
                Silakan masukkan username dan password Anda.
            </p>

        </div>


        <?php if ($error): ?>

            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?php echo e($error); ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo e($_SESSION['csrf_token']); ?>"
            >

            <div>

                <label class="form-label">
                    Username
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-person"></i>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="<?php echo e($_POST['username'] ?? ''); ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>

            </div>


            <div>

                <label class="form-label">
                    Password
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>

                </div>

            </div>


            <button type="submit" class="btn-login">
                Masuk ke Sistem
                <i class="bi bi-arrow-right ms-2"></i>
            </button>

        </form>


        <div class="login-note">
            <i class="bi bi-shield-check"></i>
            Sistem Informasi Pengaduan Sekolah
        </div>

    </div>

</div>


<script>
function togglePassword() {

    const password = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (password.type === 'password') {

        password.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');

    } else {

        password.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');

    }
}
</script>

</body>
</html>
