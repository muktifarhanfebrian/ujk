<?php
session_start();
require_once "../config.php";
require_once "../includes/auth_helper.php";

// Cek login dan role admin
redirectToLogin();
redirectNonAdminToHome();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    $author_id = $_SESSION["id"];
    $image_path = NULL;

    // Logika untuk handle file upload
    if(isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0){
        $target_dir = "../uploads/";
        $file_name = time() . '_' . basename($_FILES["fileToUpload"]["name"]);
        $target_file = $target_dir . $file_name;

        // Pindahkan file dari temp ke folder uploads
        if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)){
            $image_path = $target_file;
        } else {
            echo "Maaf, terjadi error saat mengupload file.";
        }
    }

    // Masukkan data ke database
    $sql = "INSERT INTO articles (title, content, author_id, image_path) VALUES (?, ?, ?, ?)";
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "ssis", $title, $content, $author_id, $image_path);
        
        if(mysqli_stmt_execute($stmt)){
            // Jika berhasil, kembali ke halaman admin
            header("location: admin.php");
        } else {
            echo "Oops! Terjadi kesalahan. Gagal menyimpan ke database.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>