<?php
session_start();
include 'koneksi.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/admin.php");
            } else {
                header("Location: beranda.php");
            }
            exit();
        } else {
            $errors[] = "Password salah.";
        }
    } else {
        $errors[] = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('img/bg.png');
            background-size: cover;
            background-position: center;
            height: 100vh;
            margin: 0;
        }
        .card-custom {
            background: rgba(255, 255, 255, 0.85);
            border: none;
            padding: 30px;
            border-radius: 20px;
        }
        .btn-login {
            background-color: #ff6b6b;
            color: white;
            font-weight: bold;
        }
        .btn-login:hover {
            background-color: #ff4c4c;
        }
        .input-custom {
            border-radius: 10px;
        }
        .text-link {
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center">

    <div class="card card-custom text-center" style="width: 90%; max-width: 350px;">
        <h3 class="text-danger mb-4">WELCOME</h3>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="mb-3">
                <input type="text" name="username" class="form-control input-custom" placeholder="Username" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control input-custom" placeholder="Password" required>
            </div>

            <div class="mb-3 text-start text-link">
                Belum mempunyai akun? <a href="register.php">Daftar sekarang</a>
            </div>

            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>
    </div>

</body>
</html>
