<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Registration | Excel College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        :root {
            --academy-navy: #0a192f;
            --academy-blue: #1e40af;
            --academy-gold: #eab308;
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

        /* Responsive Premium Glassmorphism Card Wrapper */
        .glass-signup-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(10, 25, 47, 0.4);
            width: 100%;
            max-width: 760px;
        }

        .hub-icon-box {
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

        .section-marker {
            font-size: 13px;
            color: var(--academy-blue);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 24px;
        }

        .form-control, .form-select {
            font-size: 14px;
            padding: 11px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--academy-blue);
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.15);
            outline: none;
        }

        /* Dynamic Field Validation Interface Colors */
        .form-control.is-valid, .form-select.is-valid {
            border-color: var(--success-clean) !important;
            background-image: none;
            background-color: #f0fdf4;
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: var(--error-clean) !important;
            background-image: none;
            background-color: #fef2f2;
        }

        .error-message-text {
            color: var(--error-clean);
            font-size: 11px;
            font-weight: 500;
            margin-top: 5px;
            display: block;
        }

        .btn-registration-submit {
            background: linear-gradient(135deg, var(--academy-blue), #1d4ed8);
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            padding: 13px 32px;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .btn-registration-submit:hover {
            background: var(--academy-navy);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(10, 25, 47, 0.3);
            transform: translateY(-1px);
        }

        .bottom-divider {
            border-top: 1px solid #e2e8f0;
            margin-top: 30px;
            padding-top: 20px;
        }
    </style>
</head>
<body>

<div class="glass-signup-card">
    <div class="text-center mb-4">
        <div class="hub-icon-box">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h3 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;">Student Signup Portal</h3>
        <p class="text-muted small">Create your digital profile to join our connected campus community</p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 border-0 rounded-3 mb-4 d-flex align-items-center justify-content-between" role="alert" style="background: rgba(239, 68, 68, 0.1); color: #b91c1c;">
            <small class="fw-medium"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></small>
            <button type="button" class="btn-close shadow-none p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <form action="process_student.php" id="signupForm" method="POST" novalidate>
        <div class="section-marker"><i class="fa-solid fa-id-card me-2"></i>Personal & Academic Information</div>
        
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Institutional Student ID</label>
                <input type="text" name="student_id" id="student_id" class="form-control shadow-sm" placeholder="e.g., STU-005" required>
                <span class="error-message-text"></span>
            </div>
            
            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Full Legal Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control shadow-sm" placeholder="Enter first and last name" required>
                <span class="error-message-text"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Email Address</label>
                <input type="email" name="email" id="email" class="form-control shadow-sm" placeholder="username@example.com" required>
                <span class="error-message-text"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">University Roll Number</label>
                <input type="text" name="roll_no" id="roll_no" class="form-control shadow-sm" placeholder="e.g., 203948" required>
                <span class="error-message-text"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Class / Department Track</label>
                <select name="class_name" id="class_name" class="form-select shadow-sm" required>
                    <option value="">-- Choose Assigned Class --</option>
                    <?php
                    $standard_college_classes = [
                        "1st Year (Pre-Engineering)",
                        "1st Year (Pre-Medical)",
                        "1st Year (ICS)",
                        "1st Year (I.Com)",
                        "1st Year (Arts)",
                        "2nd Year (Pre-Engineering)",
                        "2nd Year (Pre-Medical)",
                        "2nd Year (ICS)",
                        "2nd Year (I.Com)",
                        "2nd Year (Arts)",
                        "BS Computer Science (BSCS)",
                        "BS Information Technology (BSIT)",
                        "BS Software Engineering (BSSE)",
                        "BBA",
                        "BS English",
                        "BS Mathematics"
                    ];
                    foreach ($standard_college_classes as $class) {
                        echo "<option value='" . htmlspecialchars($class) . "'>" . htmlspecialchars($class) . "</option>";
                    }
                    ?>
                </select>
                <span class="error-message-text"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Create Account Password</label>
                <input type="password" name="password" id="password" class="form-control shadow-sm" placeholder="Minimum 8 characters" required>
                <span class="error-message-text"></span>
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" name="submit_btn" id="submitBtn" class="btn btn-registration-submit shadow-sm text-uppercase">
                Complete Enrollment <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
            </button>
        </div>
    </form>

    <div class="bottom-divider text-center">
        <span class="text-muted small">Already registered with an academic account? </span>
        <a href="../login.php?role=student" class="text-decoration-none small fw-bold text-primary">Login to Workspace</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Real-Time UI Validation Pattern Interceptor
    function runFieldAnalysis(domInput, characterRegex, failureNotice) {
        let textValue = domInput.val().trim();
        let noticeSpan = domInput.siblings('.error-message-text');
        
        if (textValue === "") {
            domInput.removeClass('is-valid is-invalid');
            noticeSpan.text("");
            return false;
        }

        if (characterRegex.test(textValue)) {
            domInput.addClass('is-valid').removeClass('is-invalid');
            noticeSpan.text("");
            return true;
        } else {
            domInput.addClass('is-invalid').removeClass('is-valid');
            noticeSpan.text(failureNotice);
            return false;
        }
    }

    // Interactive Keystroke Listeners
    $('#full_name').on('input', function() {
        runFieldAnalysis($(this), /^[a-zA-Z\s]{3,50}$/, "Names must contain 3-50 letters only.");
    });

    $('#email').on('input', function() {
        runFieldAnalysis($(this), /^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Please provide a valid structure layout email.");
    });

    // UPDATED: Separated student_id analysis trace to support custom regular expressions pattern structure
    $('#student_id').on('input', function() {
        runFieldAnalysis($(this), /^STU-\d{3,}$/i, "Format must match standard syntax pattern (e.g., STU-005).");
    });

    $('#roll_no').on('input', function() {
        runFieldAnalysis($(this), /^[0-9]+$/, "This field value requires integers only.");
    });

    $('#password').on('input', function() {
        runFieldAnalysis($(this), /^.{8,}$/, "Security code must be at least 8 characters.");
    });

    // Handle Dropdown verification state changes flawlessly
    $('#class_name').on('change', function() {
        let selectedValue = $(this).val();
        let noticeSpan = $(this).siblings('.error-message-text');
        
        if (selectedValue !== "") {
            $(this).addClass('is-valid').removeClass('is-invalid');
            noticeSpan.text("");
        } else {
            $(this).addClass('is-invalid').removeClass('is-valid');
            noticeSpan.text("Please select a valid academic class trace.");
        }
    });

    // Final Structural Verification Interceptor
    $('#signupForm').on('submit', function(event) {
        let globalFormState = true;
        
        // Checks input fields and select components collectively
        $('.form-control, .form-select').each(function() {
            let field = $(this);
            let noticeSpan = field.siblings('.error-message-text');
            let val = field.val().trim();
            
            if (val === "") {
                globalFormState = false;
                field.addClass('is-invalid');
                if(field.is('select')) {
                    noticeSpan.text("Please select a valid academic class trace.");
                } else {
                    noticeSpan.text("This field cannot be left blank.");
                }
            } else if (field.attr('id') === 'student_id' && !/^STU-\d{3,}$/i.test(val)) {
                globalFormState = false;
                field.addClass('is-invalid');
                noticeSpan.text("Format must match standard syntax pattern (e.g., STU-005).");
            } else if (field.hasClass('is-invalid')) {
                globalFormState = false;
            }
        });

        if (!globalFormState) {
            event.preventDefault();
            alert("Review form fields and fix any outstanding errors before submission.");
        }
    });
});
</script>
</body>
</html>