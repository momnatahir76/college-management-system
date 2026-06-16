<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>College Management System | Welcome</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; width: 400px; }
        h1 { color: #1a73e8; margin-bottom: 5px; font-size: 28px; }
        p { color: #5f6368; margin-bottom: 30px; }
        .role-list { display: flex; flex-direction: column; gap: 15px; }
        
        .role-link { 
            display: block; 
            padding: 15px; 
            background: #ffffff; 
            color: #3c4043; 
            text-decoration: none; 
            border: 2px solid #dadce0; 
            border-radius: 12px; 
            font-weight: 600; 
            transition: 0.3s; 
        }
        
        .role-link:hover { border-color: #1a73e8; color: #1a73e8; background: #f8f9fa; transform: scale(1.02); }
        .admin-btn { background: #f1f3f4; }
    </style>
</head>
<body>

<div class="container">
    <h1>Welcome!</h1>
    <p>Select your role to register</p>
    
    <div class="role-list">
        <!-- Folder ka naam 'registration' hai, isliye path ye hoga -->
        <a href="registration/admin_signup.php" class="role-link admin-btn">🛡️ Admin Registration</a>
        <a href="registration/teacher_signup.php" class="role-link">👨‍🏫 Teacher Registration</a>
        <a href="registration/student_signup.php" class="role-link">🎓 Student Registration</a>
        <a href="registration/parent_signup.php" class="role-link">👪 Parent Registration</a>
    </div>

    <div style="margin-top: 25px; font-size: 14px;">
        Already have an account? <a href="login.php" style="color: #1a73e8; text-decoration: none; font-weight: bold;">Login here</a>
    </div>
</div>

</body>
</html>