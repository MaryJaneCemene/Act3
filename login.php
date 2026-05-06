<?php
session_start();
require_once 'db_config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #0f172a;
            background-image: radial-gradient(circle at top, #1e293b, #0f172a);
            color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .glass-card { 
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 8px;
        }
        .form-control::placeholder { color: #94a3b8; }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #10b981;
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
            color: #fff;
        }
        .btn-emerald {
            background-color: #10b981;
            color: #0f172a;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            transition: 0.3s;
        }
        .btn-emerald:hover { background-color: #059669; color: #fff; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="w-100" style="max-width: 450px;">
        <div class="glass-card p-5">
            <h2 class="text-center mb-4 fw-bold" style="color: #10b981;">System Access</h2>

            <?php if($error): ?>
                <div class="alert alert-danger bg-danger text-white border-0 text-center"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label text-light">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-light">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-emerald py-2">Login</button>
                </div>
                <div class="mt-4 text-center">
                    <small class="text-muted">Don't have an account? <a href="register.php" style="color: #10b981; text-decoration: none;">Register here</a></small>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>