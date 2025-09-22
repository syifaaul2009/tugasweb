<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "loginsip") or die("Koneksi gagal: " . mysqli_connect_error());

$msg = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM tb_users WHERE username = '$username'");
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'];

            // Redirect based on user role
            if ($user['role'] === 'admin') {
                header("Location: dashboard.php"); // redirect to admin dashboard
            } else {
                header("Location: profil.php"); // redirect to user dashboard
            }
            exit(); // Ensure no further code is executed after redirection
        } else {
            $msg = "Password salah!";
        }
    } else {
        $msg = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        .login-container {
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
    <div class="login-container">
        <h2>Form Login</h2>
        <form method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" id="password" name="password" placeholder="Password" required><br>
    
    <button name="login">Login</button>
</form>

        <p style="color:red;"><?php echo $msg; ?></p>
        <a href="register.php">Belum punya akun? Daftar</a>
   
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
