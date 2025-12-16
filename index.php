<?php
session_start();
require "config.php";

$error = "";

if (isset($_POST['login'])) {
    $nim = $_POST['nim'];
    $password = $_POST['password'];

    $q = mysqli_query($db, "SELECT * FROM users WHERE nim='$nim'");
    $data = mysqli_fetch_assoc($q);

    if ($data && $password === $data['password']) {
        $_SESSION['id']   = $data['id'];
        $_SESSION['nim']  = $data['nim'];
        $_SESSION['role'] = $data['role'];

        header("Location: Admin/index.php");
        exit;
    } else {
        $error = "NIM atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login SIAKAD</title>

<style>
* {
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    background: linear-gradient(135deg, #d32f2f, #f44336);
    height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-box {
    width: 340px;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.login-box h2 {
    text-align: center;
    margin-bottom: 5px;
    color: #d32f2f;
}

.login-box p {
    text-align: center;
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-size: 13px;
    color: #555;
}

.form-group input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.form-group input:focus {
    border-color: #d32f2f;
    outline: none;
}

button {
    width: 100%;
    background: #d32f2f;
    color: #fff;
    border: none;
    padding: 11px;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #b71c1c;
}

.error {
    background: #fdecea;
    color: #c62828;
    padding: 10px;
    border-radius: 6px;
    font-size: 14px;
    margin-bottom: 15px;
    text-align: center;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>SIAKAD</h2>
    <p>Silakan login untuk masuk sistem</p>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" placeholder="Masukkan NIM" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
