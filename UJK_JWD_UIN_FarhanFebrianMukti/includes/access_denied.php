<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .access-denied-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        .icon-large {
            font-size: 5rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: white;
        }
    </style>
</head>
<body>
    <div class="access-denied-card">
        <div class="icon-large">
            <i class="bi bi-shield-exclamation"></i>
        </div>
        <h2 class="text-danger mb-3">Access Denied</h2>
        <p class="text-muted mb-4">
            Maaf, Anda tidak memiliki akses ke halaman ini. 
            Hanya administrator yang dapat mengakses fitur upload artikel.
        </p>
        
        <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
            <p class="text-info mb-4">
                <strong>Role Anda:</strong> 
                <?php echo isset($_SESSION["role"]) ? ucfirst($_SESSION["role"]) : "User"; ?>
            </p>
        <?php endif; ?>
        
        <div class="d-grid gap-2">
            <a href="../index.php" class="btn btn-home">
                <i class="bi bi-house-door me-2"></i>
                Kembali ke Halaman Utama
            </a>
            
            <?php if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true): ?>
                <a href="../auth/login.php" class="btn btn-outline-primary">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
