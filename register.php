<?php
include 'koneksi.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password1 = $_POST['password'];
    $password2 = $_POST['confirm_password'];

    if (empty($username) || empty($password1) || empty($password2)) {
        $errors[] = "Semua kolom harus diisi.";
    } elseif ($password1 !== $password2) {
        $errors[] = "Password tidak cocok.";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $errors[] = "Username sudah digunakan.";
        } else {
            $hash = password_hash($password1, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$hash', 'user')");
            if ($insert) {
                $success = "Registrasi berhasil! <a href='index.php'>Login di sini</a>.";
            } else {
                $errors[] = "Gagal menyimpan data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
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
        .btn-register {
            background-color: #ff6b6b;
            color: white;
            font-weight: bold;
        }
        .btn-register:hover {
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
        <h3 class="text-danger mb-4">DAFTAR AKUN</h3>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
        <?php elseif (!empty($success)): ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-3">
                <input type="text" name="username" class="form-control input-custom" placeholder="Username" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control input-custom" placeholder="Password" required>
            </div>

            <div class="mb-3">
                <input type="password" name="confirm_password" class="form-control input-custom" placeholder="Konfirmasi Password" required>
            </div>

            <div class="mb-3 text-start text-link">
                Sudah punya akun? <a href="index.php">Login di sini</a>
            </div>

            <button type="submit" class="btn btn-register w-100">Register</button>
        </form>
    </div>

</body>
</html>
