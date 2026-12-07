<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: data_anggota.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM LOGIN</title>
</head>
<body>
    <h1><b>Login Perpustakaan</b></h1>

    <?php if (isset($_SESSION['login_error'])) {
    echo "<p style='color:red'>" . htmlspecialchars($_SESSION['login_error']) . "</p>";
    unset($_SESSION['login_error']);
    } ?>
    
    <form action="proses_login.php" method="post">
        <label for="username">Username</label><br>
        <input type="text" name="nama" id="nama"><br>

        <label for="password">Password</label><br>
        <input type="password" name="pass" id="pass"><br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>