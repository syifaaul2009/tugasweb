<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "loginsip") or die("Koneksi gagal: " . mysqli_connect_error());

$msg = '';

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hp       = mysqli_real_escape_string($conn, $_POST['hp']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $role     = 'pelanggan';

    // Check if email/username is already used
    $cek = mysqli_query($conn, "SELECT * FROM tb_users WHERE email = '$email' OR username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $msg = "Email atau Username sudah terdaftar!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO tb_users (nama, email, username, password, hp, alamat, role)
                VALUES ('$nama', '$email', '$username', '$hashed', '$hp', '$alamat', '$role')";
        if (mysqli_query($conn, $sql)) {
            $msg = "Registrasi berhasil! <a href='login.php'>Login di sini</a>";
        } else {
            $msg = "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffe6f2; /* Light pink background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-container {
            background-color: #fff; /* White background for the form */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        h2 {
            color: #ff66b2; /* Pink color for the heading */
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ff66b2; /* Pink border */
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            background-color: #ff66b2; /* Pink button */
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #ff3385; /* Darker pink on hover */
        }
        p {
            color: red; /* Red color for error messages */
        }
        a {
            color: #ff66b2; /* Pink color for the link */
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Form Register</h2>
        <form method="post">
            <input type="text" name="nama" placeholder="Nama lengkap" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="text" name="username" placeholder="Username" required><br>
           <input type="password" id="password" name="password" placeholder="Password" required><br>
            <input type="text" name="hp" placeholder="Nomor HP" required><br>
            <input type="text" name="alamat" placeholder="Alamat" required><br>
            <button name="register">Daftar</button>
        </form>
        <p style="color:red;"><?php echo $msg; ?></p>
        <a href="login.php">Sudah punya akun? Login</a>
    </div>
     <script>
    const showPasswordCheckbox = document.getElementById('showPassword');
    const passwordInput = document.getElementById('password');

    showPasswordCheckbox.addEventListener('change', function() {
        if (this.checked) {
            passwordInput.type = 'text';
        } else {
            passwordInput.type = 'password';
        }
    });
</script>
</body>
</html>
