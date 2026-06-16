<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>College Management System</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar .logo { font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover { color: #3498db; }
        .logout-btn { background: #e74c3c; padding: 7px 15px; border-radius: 4px; }
        .logout-btn:hover { background: #c0392b !important; }
        .container { padding: 30px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">CMS PORTAL</div>
        <div class="nav-links">
            <span>Hi, <b><?php echo $_SESSION['user_name']; ?></b></span>
            <a href="#">Profile</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    <div class="container">