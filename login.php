<?php

require_once 'config.php';

// kalau sudah login
if(isset($_SESSION['login'])){

    header("Location: index.php");
    exit;

}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // cek email
    $stmt = $conn->prepare("
        SELECT * FROM users
        WHERE email = ?
    ");

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        // verifikasi password hash
        if(password_verify($password, $user['password'])){

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit;

        }else{

            $error = "Password salah!";

        }

    }else{

        $error = "Email tidak ditemukan!";

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Alumni</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial,sans-serif;
}

.login-card{
    width:100%;
    max-width:420px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.form-control{
    height:50px;
    border-radius:10px;
}

.btn-login{
    height:50px;
    border-radius:10px;
    font-weight:bold;
}

.title{
    text-align:center;
    margin-bottom:25px;
}

</style>

</head>

<body>

<div class="login-card">

    <div class="title">

        <h2 class="fw-bold">
            Sistem Alumni
        </h2>

        <p class="text-muted">
            Silakan login terlebih dahulu
        </p>

    </div>

    <?php if($error != "") : ?>

        <div class="alert alert-danger">

            <?= $error; ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">

            <label>Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   required>

        </div>

        <div class="mb-4">

            <label>Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   required>

        </div>

        <button type="submit"
                class="btn btn-primary w-100 btn-login">

            LOGIN

        </button>

    </form>

</div>

</body>
</html>