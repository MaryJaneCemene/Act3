<?php
session_start();
require_once 'db_config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $target_dir = "uploads/"; 
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = basename($_FILES["profile_pic"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name; 
    
    if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO users (username, password, address, profile_pic) 
                VALUES ('$username', '$password', '$address', '$target_file')";
                
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success bg-success text-dark border-0'>Registration successful! <a href='login.php' class='alert-link text-dark text-decoration-underline'>Login here</a></div>";
        } else {
            $message = "<div class='alert alert-danger bg-danger text-white border-0'>Error saving to database: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger bg-danger text-white border-0'>Sorry, there was an error uploading your file.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #0f172a;
            background-image: radial-gradient(circle at top, #1e293b, #0f172a);
            color: #f8fafc;
            min-height: 100vh;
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

<div class="container d-flex justify-content-center py-5">
    <div class="w-100" style="max-width: 500px;">
        <div class="glass-card p-5">
            <h2 class="text-center mb-4 fw-bold" style="color: #10b981;">Create Account</h2>

            <?php echo $message; ?>

            <form action="register.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label text-light">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light">Address</label>
                    <input type="text" name="address" class="form-control" placeholder="Enter your full address" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-light">2x2 Picture</label>
                    <input type="file" name="profile_pic" class="form-control" accept="image/*" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-emerald py-2">Register</button>
                </div>
                <div class="mt-4 text-center">
                    <small class="text-muted">Already have an account? <a href="login.php" style="color: #10b981; text-decoration: none;">Login here</a></small>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>