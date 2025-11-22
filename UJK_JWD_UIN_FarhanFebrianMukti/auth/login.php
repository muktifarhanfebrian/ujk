<?php
// Mulai session
session_start();
require_once "../includes/auth_helper.php";

// Jika pengguna sudah login, redirect berdasarkan role
if(isLoggedIn()){
    if(isAdmin()){
        header("location: ../admin/admin.php");
    } else {
        header("location: ../index.php");
    }
    exit;
}

// Sertakan file config
require_once "../config.php";

// Logika pemrosesan form
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    
    // Siapkan statement select
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "s", $param_username);
        $param_username = $username;
        
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_store_result($stmt);
            
            // Cek jika username ada, lalu verifikasi password
            if(mysqli_stmt_num_rows($stmt) == 1){                    
                mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $role);
                if(mysqli_stmt_fetch($stmt)){
                    if(password_verify($password, $hashed_password)){
                        // Password benar, mulai session baru
                        session_start();
                        
                        // Simpan data di session
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username;                            
                        $_SESSION['role'] = $role; // Simpan role pengguna

                        // Redirect berdasarkan role
                        if($role == 'admin'){
                            header("location: ../admin/admin.php");
                        } else {
                            header("location: ../index.php");
                        }
                        exit;
                    } else{
                        // Password salah
                        echo "Password yang Anda masukkan salah.";
                    }
                }
            } else{
                // Username tidak ditemukan
                echo "Username tidak ditemukan.";
            }
        } else{
            echo "Oops! Terjadi kesalahan.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{ font: 14px sans-serif; }
        .wrapper{ width: 360px; padding: 20px; margin: 50px auto; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Login</h2>
        <p>Silakan masukkan kredensial Anda untuk login.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>    
            <div class="form-group mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Login">
            </div>
            <p>Belum punya akun? <a href="signup.php">Daftar sekarang</a>.</p>
            <a href="../index.php">← Kembali ke Halaman Utama</a>
        </form>
    </div>
</body>
</html>