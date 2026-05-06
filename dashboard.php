<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$user_data = null;

$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user_data = mysqli_fetch_assoc($result);
} else {
    echo "Error fetching user data.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #0f172a; 
            color: #f8fafc;
        }
        .navbar {
            background-color: rgba(30, 41, 59, 0.9);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-card { 
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .profile-pic { 
            width: 150px; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 12px;
            border: 3px solid #10b981; /* Emerald border */
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
            margin-top: -75px; 
            background-color: #1e293b;
        }
        .info-box {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
        }
        .btn-logout {
            background-color: #ef4444;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            transition: 0.3s;
        }
        .btn-logout:hover { background-color: #dc2626; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" style="color: #10b981;" href="#">DBCemene Portal</a>
        <span class="navbar-text text-light">
            Active Session: <strong><?php echo htmlspecialchars($user_data['username']); ?></strong>
        </span>
    </div>
</nav>

<div class="container d-flex justify-content-center">
    <div class="w-100 mt-4" style="max-width: 600px;">
        <div class="glass-card p-5 text-center mt-4">
            
            <div class="mb-4">
                <?php if (!empty($user_data['profile_pic'])): ?>
                    <img src="<?php echo htmlspecialchars($user_data['profile_pic']); ?>" alt="Profile Picture" class="profile-pic">
                <?php else: ?>
                    <div class="profile-pic d-flex align-items-center justify-content-center text-muted mx-auto">
                        No Image
                    </div>
                <?php endif; ?>
            </div>

            <h3 class="fw-bold mb-1 text-light"><?php echo htmlspecialchars($user_data['username']); ?></h3>
            <p style="color: #10b981;">Registered Member</p>
            
            <hr class="border-secondary mb-4">

            <div class="text-start info-box p-4 mb-4">
                <h5 class="fw-bold text-light border-bottom border-secondary pb-2 mb-3">Profile Data</h5>
                <p class="mb-2"><strong class="text-secondary">Username:</strong> <span class="ms-2 text-light"><?php echo htmlspecialchars($user_data['username']); ?></span></p>
                <p class="mb-0"><strong class="text-secondary">Address:</strong> <span class="ms-2 text-light"><?php echo htmlspecialchars($user_data['address']); ?></span></p>
            </div>

            <div class="mt-4">
                <a href="logout.php" class="btn btn-logout px-5 shadow-sm py-2">Secure Logout</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>