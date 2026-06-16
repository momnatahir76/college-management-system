<?php 
session_start(); 

// Dynamic Role Configuration Engine
$allowed_roles = ['admin', 'teacher', 'student', 'parent'];
$selected_role = isset($_GET['role']) ? trim(strtolower($_GET['role'])) : '';

// Map clean URL parameter names to your database tables
$db_role_map = [
    'admin'   => 'admins',
    'teacher' => 'teachers',
    'student' => 'students',
    'parent'  => 'parents'
];

$role_config = [
    'admin' => [
        'title' => 'Admin Control Center',
        'subtitle' => 'System administrator login gateway',
        'icon' => 'fa-user-shield',
        'bg' => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)'
    ],
    'teacher' => [
        'title' => 'Faculty Classroom Desk',
        'subtitle' => 'Instructor and professor management portal',
        'icon' => 'fa-chalkboard-user',
        'bg' => 'linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%)'
    ],
    'student' => [
        'title' => 'Student Learning Space',
        'subtitle' => 'Access your academic records and notices',
        'icon' => 'fa-user-graduate',
        'bg' => 'linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%)'
    ],
    'parent' => [
        'title' => 'Parent & Guardian Hub',
        'subtitle' => 'Monitor student progress tracking sheets',
        'icon' => 'fa-users-viewfinder',
        'bg' => 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%)'
    ],
    'default' => [
        'title' => 'Institutional Portal Gateway',
        'subtitle' => 'Select your target assignment to sign in',
        'icon' => 'fa-graduation-cap',
        'bg' => 'linear-gradient(135deg, #0a192f 0%, #1e40af 100%)'
    ]
];

// Determine final UI theme application state
$current_theme = in_array($selected_role, $allowed_roles) ? $role_config[$selected_role] : $role_config['default'];
$mapped_db_role = in_array($selected_role, $allowed_roles) ? $db_role_map[$selected_role] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gateway Sign In | Excel College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        :root {
            --academy-navy: #0a192f;
            --academy-blue: #1e40af;
            --border-clean: rgba(255, 255, 255, 0.2);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: <?php echo $current_theme['bg']; ?>;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            background-attachment: fixed;
        }

        .glass-login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 3rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(10, 25, 47, 0.3);
            width: 100%;
            max-width: 440px;
            transition: transform 0.3s ease;
        }

        .role-avatar-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--academy-blue), var(--academy-navy));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px auto;
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.2);
        }

        .form-control, .form-select {
            font-size: 14px;
            padding: 11px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--academy-blue);
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.15);
        }

        .btn-academy-submit {
            background-color: var(--academy-blue);
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            padding: 12px;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .btn-academy-submit:hover {
            background-color: var(--academy-navy);
            box-shadow: 0 8px 20px rgba(10, 25, 47, 0.2);
            transform: translateY(-1px);
        }

        .divider-line {
            border-top: 1px solid #e2e8f0;
            margin-top: 24px;
            padding-top: 16px;
        }
    </style>
</head>
<body>

<div class="glass-login-card">
    <div class="text-center mb-4">
        <div class="role-avatar-wrapper">
            <i class="fa-solid <?php echo $current_theme['icon']; ?>"></i>
        </div>
        <h3 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;"><?php echo $current_theme['title']; ?></h3>
        <p class="text-muted small px-2"><?php echo $current_theme['subtitle']; ?></p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 border-0 rounded-3 mb-3 d-flex align-items-center justify-content-between" role="alert" style="background: rgba(239, 68, 68, 0.1); color: #b91c1c;">
            <small class="fw-medium"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></small>
            <button type="button" class="btn-close shadow-none p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <form action="process_login.php" method="POST" id="loginForm">
        
        <?php if (!empty($mapped_db_role)): ?>
            <input type="hidden" name="role" value="<?php echo htmlspecialchars($selected_role); ?>">
        <?php else: ?>
            <div class="mb-3">
                <label class="form-label small fw-bold text-dark">Portal Assignment</label>
                <select name="role" class="form-select shadow-sm" required>
                    <option value="" selected disabled>Select profile assignment role...</option>
                    <option value="admin">Administrator Control Center</option>
                    <option value="teacher">Faculty Classroom Desk</option>
                    <option value="student">Student Learning Space</option>
                    <option value="parent">Parent Hub</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Institutional Email</label>
            <div class="position-relative">
                <input type="email" name="email" id="loginEmail" class="form-control shadow-sm" placeholder="name@excelcollege.edu" required>
                <div class="invalid-feedback text-danger small mt-1">Please include a complete, valid email layout.</div>
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label small fw-bold text-dark mb-0">System Security Password</label>
            </div>
            <input type="password" name="password" class="form-control shadow-sm" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login_btn" class="btn btn-academy-submit w-100 shadow-sm text-uppercase">
            Verify & Secure Login
        </button>
    </form>

    <div class="divider-line text-center">
        <p class="text-muted small mb-1">Forgot assignment credentials? Contact Admin.</p>
        <a href="index2.php" class="text-decoration-none small fw-bold text-primary"><i class="fa-solid fa-arrow-left-long me-1"></i> Return to Homepage</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#loginEmail').on('input', function() {
        let emailField = $(this);
        let currentString = emailField.val();
        let verificationRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if(!verificationRegex.test(currentString) && currentString.length > 0) {
            emailField.addClass('is-invalid');
        } else {
            emailField.removeClass('is-invalid').addClass('is-valid');
        }
    });
});
</script>

</body>
</html>