<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Portal Registration | Excel College</title>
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

        /* Responsive Premium Glassmorphic Card Container */
        .glass-parent-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 3rem 2.5rem;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(10, 25, 47, 0.4);
            width: 100%;
            max-width: 520px;
        }

        .parent-icon-avatar {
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

        /* Real-Time Framework Input Field Validation Colors */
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

        .field-error-notice {
            color: var(--error-clean);
            font-size: 11px;
            font-weight: 500;
            margin-top: 5px;
            display: block;
        }

        .btn-parent-submit {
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

        .btn-parent-submit:hover {
            background: var(--academy-navy);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(10, 25, 47, 0.3);
            transform: translateY(-1px);
        }

        .footer-line-separator {
            border-top: 1px solid #e2e8f0;
            margin-top: 25px;
            padding-top: 18px;
        }
    </style>
</head>
<body>

<div class="glass-parent-card">
    <div class="text-center mb-4">
        <div class="parent-icon-avatar">
            <i class="fa-solid fa-users-rectangle"></i>
        </div>
        <h3 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;">Parent Sign Up</h3>
        <p class="text-muted small">Register an account to monitor your child's academic tracking parameters</p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 border-0 rounded-3 mb-4 d-flex align-items-center justify-content-between" role="alert" style="background: rgba(239, 68, 68, 0.1); color: #b91c1c;">
            <small class="fw-medium"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></small>
            <button type="button" class="btn-close shadow-none p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <form action="process_parent.php" id="parentForm" method="POST" novalidate>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Parent Full Name</label>
            <input type="text" name="full_name" id="full_name" class="form-control shadow-sm" placeholder="e.g., John Doe" required>
            <span class="field-error-notice"></span>
        </div>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Student Roll Number</label>
            <input type="text" name="student_roll_no" id="roll_no" class="form-control shadow-sm" placeholder="e.g., 22045" required>
            <span class="field-error-notice"></span>
        </div>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Email Address</label>
            <input type="email" name="email" id="email" class="form-control shadow-sm" placeholder="parent@example.com" required>
            <span class="field-error-notice"></span>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Mobile Contact Number</label>
            <input type="text" name="phone" id="phone" class="form-control shadow-sm" placeholder="e.g., 03001234567" required>
            <span class="field-error-notice"></span>
        </div>
        
        <div class="mb-4">
            <label class="form-label small fw-bold text-dark">System Access Password</label>
            <input type="password" name="password" id="password" class="form-control shadow-sm" placeholder="Minimum 8 characters" required>
            <span class="field-error-notice"></span>
        </div>

        <button type="submit" name="parent_submit" id="submitBtn" class="btn btn-parent-submit shadow-sm text-uppercase">
            Register Parent Account <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
        </button>
    </form>

    <div class="footer-line-separator text-center">
        <span class="text-muted small">Already have a personal tracking account? </span>
        <a href="../login.php?role=parent" class="text-decoration-none small fw-bold text-primary">Login here</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Interactive Form Field Structural Validator Rules
    function evaluateFieldLayout(inputSelector, complianceRegex, errorNotification) {
        let textValue = inputSelector.val().trim();
        let targetSpanNotice = inputSelector.siblings('.field-error-notice');
        
        if (textValue === "") {
            inputSelector.removeClass('is-valid is-invalid');
            targetSpanNotice.text("");
            return false;
        }

        if (complianceRegex.test(textValue)) {
            inputSelector.addClass('is-valid').removeClass('is-invalid');
            targetSpanNotice.text("");
            return true;
        } else {
            inputSelector.addClass('is-invalid').removeClass('is-valid');
            targetSpanNotice.text(errorNotification);
            return false;
        }
    }

    // Live Keyup Listener Registers
    $('#full_name').on('input', function() {
        evaluateFieldLayout($(this), /^[a-zA-Z\s]{3,50}$/, "Name components require 3-50 alphabet characters only.");
    });

    $('#roll_no').on('input', function() {
        evaluateFieldLayout($(this), /^[0-9]+$/, "Student link keys require numeric roll numbers only.");
    });

    $('#email').on('input', function() {
        evaluateFieldLayout($(this), /^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Please specify a valid tracking email address layout.");
    });

    $('#phone').on('input', function() {
        evaluateFieldLayout($(this), /^[0-9]{10,15}$/, "Contact lines must contain between 10 to 15 digits.");
    });

    $('#password').on('input', function() {
        evaluateFieldLayout($(this), /^.{8,}$/, "Security passwords require at least 8 characters.");
    });

    // Final Form Submission Intercept Gate
    $('#parentForm').on('submit', function(event) {
        let systemSubmitState = true;
        
        $('input').each(function() {
            let coreField = $(this);
            if (coreField.hasClass('is-invalid') || coreField.val().trim() === "") {
                systemSubmitState = false;
                coreField.addClass('is-invalid');
            }
        });

        if (!systemSubmitState) {
            event.preventDefault();
            alert("Please verify all data layouts and fix outstanding errors before registering accounts.");
        }
    });
});
</script>
</body>
</html>