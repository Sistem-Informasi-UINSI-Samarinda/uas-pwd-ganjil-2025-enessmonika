<?php
session_start();
include 'config/koneksi.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body style="
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#3a2a1f,#7a5230);
">

<div class="login-box">

    <h2>Welcome Backstage</h2>

    <?php
    if(isset($_POST['login'])){
        $input = $_POST['username'];
        $password = $_POST['password'];

        if(filter_var($input, FILTER_VALIDATE_EMAIL)){
            $query = "SELECT * FROM users WHERE email='$input'";
        } else {
            $query = "SELECT * FROM users WHERE username='$input'";
        }

        $result = mysqli_query($koneksi, $query);

        if(mysqli_num_rows($result) > 0){
            $row = mysqli_fetch_assoc($result);

            if(password_verify($password, $row['password'])){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
                $_SESSION['username'] = $row['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                echo "<div class='error'>Password salah</div>";
            }
        } else {
            echo "<div class='error'>Username / Email tidak ditemukan</div>";
        }
    }
    ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username / Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">LOGIN</button>
    </form>

</div>

</body>
</html>
