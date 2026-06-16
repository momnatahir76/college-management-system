<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Administration Enrollment | Excel College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        :root {
            --academy-navy: #0a192f;
            --academy-blue: #1e40af;
            --success-clean: #16a34a;
            --error-clean: #dc2626;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0a192f 0%, #1e40af 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 40px 20px;
            background-attachment: fixed;
        }

        /* Responsive Premium Glassmorphism Administrative Form Layout Card */
        .glass-admin-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 3rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(10, 25, 47, 0.4);
            width: 100%;
            max-width: 480px;
        }

        .admin-icon-shield {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--academy-blue), var(--academy-navy));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 15px auto;
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.2);
        }

        .form-control {
            font-size: 14px;
            padding: 11px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--academy-blue);
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.15);
        }

        /* Form Controls Interactive Validation Elements */
        .form-control.is-valid {
            border-color: var(--success-clean) !important;
            background-image: none;
            background-color: #f0fdf4;
        }

        .form-control.is-invalid {
            border-color: var(--error-clean) !important;
            background-image: none;
            background-color: #fef2f2;
        }

        .validation-error-alert {
            color: var(--error-clean);
            font-size: 11px;
            font-weight: 500;
            margin-top: 5px;
            display: block;
        }

        .btn-admin-submit {
            background: linear-gradient(135deg, var(--academy-blue), #1d4ed8);
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            padding: 13px;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            width: 100%;
        }

        .btn-admin-submit:hover {
            background: var(--academy-navy);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(10, 25, 47, 0.3);
            transform: translateY(-1px);
        }

        .return-link-container {
            border-top: 1px solid #e2e8f0;
            margin-top: 25px;
            padding-top: 18px;
        }
    </style>
</head>
<body>

<div class="glass-admin-card">
    <div class="text-center mb-4">
        <div class="admin-icon-shield">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <h3 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;">Admin Signup</h3>
        <p class="text-muted small">Establish master system privileges to control college configuration environments</p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 border-0 rounded-3 mb-4 d-flex align-items-center justify-content-between" role="alert" style="background: rgba(239, 68, 68, 0.1); color: #b91c1c;">
            <small class="fw-medium"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></small>
            <button type="button" class="btn-close shadow-none p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <form action="process_admin.php" id="adminForm" method="POST" novalidate>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Institutional Admin ID</label>
            <input type="text" name="admin_id" id="admin_id" class="form-control shadow-sm" placeholder="e.g., 1001" required>
            <span class="validation-error-alert"></span>
        </div>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Full Administrative Name</label>
            <input type="text" name="full_name" id="full_name" class="form-control shadow-sm" placeholder="Enter full name" required>
            <span class="validation-error-alert"></span>
        </div>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Official Institutional Email</label>
            <input type="email" name="email" id="email" class="form-control shadow-sm" placeholder="admin@excelcollege.edu" required>
            <span class="validation-error-alert"></span>
        </div>
        
        <div class="mb-4">
            <label class="form-label small fw-bold text-dark">System Security Password</label>
            <input type="password" name="password" id="password" class="form-control shadow-sm" placeholder="Minimum 8 characters" required>
            <span class="validation-error-alert"></span>
        </div>

        <button type="submit" name="admin_submit" id="submitBtn" class="btn btn-admin-submit shadow-sm text-uppercase">
            Register Admin Account <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
        </button>
    </form>

    <div class="return-link-container text-center">
        <a href="../login.php?role=admin" class="text-decoration-none small fw-bold text-primary">
            <i class="fa-solid fa-arrow-left me-1"></i> Return to Administrative Desk
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Structural Pattern Real-time Verification Interceptor
    function runStructuralValidation(inputElement, checkingRegex, notificationString) {
        let textValue = inputElement.val().trim();
        let noticeSpan = inputElement.siblings('.validation-error-alert');
        
        if (textValue === "") {
            inputElement.removeClass('is-valid is-invalid');
            noticeSpan.text("");
            return false;
        }

        if (checkingRegex.test(textValue)) {
            inputElement.addClass('is-valid').removeClass('is-invalid');
            noticeSpan.text("");
            return true;
        } else {
            inputElement.addClass('is-invalid').removeClass('is-valid');
            noticeSpan.text(notificationString);
            return false;
        }
    }

    // Input Keystroke Listeners
    $('#admin_id').on('input', function() {
        runStructuralValidation($(this), /^[0-9]+$/, "Admin ID parameters require numeric values only.");
    });

    $('#full_name').on('input', function() {
        runStructuralValidation($(this), /^[a-zA-Z\s]{3,50}$/, "Administrative name tokens must be 3-50 alphabet characters.");
    });

    $('#email').on('input', function() {
        runStructuralValidation($(this), /^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Please use a valid institution layout email address.");
    });

    $('#password').on('input', function() {
        runStructuralValidation($(this), /^.{8,}$/, "Security keys require a minimum of 8 characters.");
    });

    // Form Submission Intercept gate
    $('#adminForm').on('submit', function(event) {
        let executionState = true;
        
        $('input').each(function() {
            let field = $(this);
            if (field.hasClass('is-invalid') || field.val().trim() === "") {
                executionState = false;
                field.addClass('is-invalid');
            }
        });

        if (!executionState) {
            event.preventDefault();
            alert("Verify input values and resolve outstanding layout errors before building the master node.");
        }
    });
});
</script>
</body>
</html>