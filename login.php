<?php

session_start();

// koneksi database
$db = mysqli_connect("127.0.0.1", "root", "", "crud-el");

// cek koneksi
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$error = false;
$errorMessage = "";

if (isset($_POST['login'])) {

    // ambil data dari form
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // cek username
    $result = mysqli_query($db, "SELECT * FROM akun WHERE username='$username'");

    if (mysqli_num_rows($result) == 1) {

        $data = mysqli_fetch_assoc($result);

       // cek password
if ($password == $data['password']) {

    // buat session
    $_SESSION['login'] = true;
    $_SESSION['id_akun'] = $data['id_akun'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['email'] = $data['email'];
    $_SESSION['level'] = $data['level'];

    header("Location: index.php");
    exit;

} else {

    $error = true;
    $errorMessage = "Password salah!";
}
    } else {

        $error = true;
        $errorMessage = "Username tidak ditemukan!";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body{
            background: #0d6efd;
            height: 100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{
            background:white;
            padding:30px;
            border-radius:15px;
            width:100%;
            max-width:400px;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
        }

        .form-control{
            border-radius:10px;
        }

        .btn-primary{
            border-radius:10px;
        }

        .logo{
            width:80px;
        }
    </style>
</head>
<body>

<div class="login-box">

    <div class="text-center mb-4">
        <img src="assets/img/logo.svg" class="logo mb-3">
        <h3>Silahkan Login</h3>
    </div>

    <?php if($error) : ?>
        <div class="alert alert-danger">
            <?= $errorMessage; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">

        <div class="form-floating mb-3">
            <input type="text"
                   name="username"
                   class="form-control"
                   id="username"
                   placeholder="Username"
                   required>

            <label for="username">
                <i class="fa fa-user"></i>
                Username
            </label>
        </div>

        <div class="form-floating mb-3">
            <input type="password"
                   name="password"
                   class="form-control"
                   id="password"
                   placeholder="Password"
                   required>

            <label for="password">
                <i class="fa fa-lock"></i>
                Password
            </label>
        </div>

        <button type="submit"
                name="login"
                class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>