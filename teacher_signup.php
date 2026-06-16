<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Registration | Excel College</title>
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

        /* Glassmorphic Multi-Column Registration Card Panel */
        .glass-faculty-card {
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

        .faculty-icon-avatar {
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

        .section-label-bar {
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
        }

        /* Responsive Input Validation Feedback States */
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

        .field-error-notice {
            color: var(--error-clean);
            font-size: 11px;
            font-weight: 500;
            margin-top: 5px;
            display: block;
        }

        .btn-faculty-submit {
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

        .btn-faculty-submit:hover {
            background: var(--academy-navy);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(10, 25, 47, 0.3);
            transform: translateY(-1px);
        }

        .footer-line-separator {
            border-top: 1px solid #e2e8f0;
            margin-top: 30px;
            padding-top: 20px;
        }
    </style>
</head>
<body>

<div class="glass-faculty-card">
    <div class="text-center mb-4">
        <div class="faculty-icon-avatar">
            <i class="fa-solid fa-chalkboard-user"></i>
        </div>
        <h3 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;">Faculty Registration Sheet</h3>
        <p class="text-muted small">Create an instructor account profile to deploy digital classroom utilities</p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 border-0 rounded-3 mb-4 d-flex align-items-center justify-content-between" role="alert" style="background: rgba(239, 68, 68, 0.1); color: #b91c1c;">
            <small class="fw-medium"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></small>
            <button type="button" class="btn-close shadow-none p-2" data-bs-dismiss="alert" aria-label="Close" style="font-size: 10px;"></button>
        </div>
    <?php endif; ?>

    <form action="process_teacher.php" id="teacherForm" method="POST" novalidate>
        <div class="section-label-bar"><i class="fa-solid fa-graduation-cap me-2"></i>Faculty Profile Parameters</div>
        
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Official Teacher ID</label>
                <input type="text" name="teacher_id" id="teacher_id" class="form-control shadow-sm is-valid" value="TCH-(Auto Generated)" readonly style="background-color: #f8fafc; font-weight: 600; color: #475569;">
                <span class="field-error-notice"></span>
            </div>
            
            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Full Instructor Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control shadow-sm" placeholder="e.g., Prof. Dr. Jane Doe" required>
                <span class="field-error-notice"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Academic Department Assignment</label>
                <select name="department" id="department" class="form-select shadow-sm" required>
                    <option value="">-- Select Department --</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Urdu">Urdu</option>
                     <option value="English">English</option>
                     <option value="Biology">Biology</option>
                     <option value="Pakistan Studies">Pakistan Studies</option>
                     <option value="Economics">Economics</option>
                     <option value="Islamiat">Islamiat</option>
                     <option value="Information Technology">Information Technology</option>
                    <option value="Mathematics">Mathematics</option>
                    <option value="Physics">Physics</option>
                    <option value="Chemistry">Chemistry</option>
                    <option value="Commerce & Arts">Commerce & Arts</option>
                </select>
                <span class="field-error-notice"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Professional Qualification Tier</label>
                <select name="qualification" id="qualification" class="form-select shadow-sm" required>
                    <option value="">-- Select Qualification --</option>
                    <option value="BSCS">BSCS</option>
                    <option value="Masters">Masters</option>
                    <option value="BSIT">BSIT</option>
                    <option value="MCS / MIT">MCS / MIT</option>
                    <option value="MS / M.Phil Computer Science">MS / M.Phil Computer Science</option>
                    <option value="M.Phil Mathematics">M.Phil Mathematics</option>
                    <option value="Ph.D. Scholar">Ph.D. Scholar</option>
                </select>
                <span class="field-error-notice"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">Institutional Email Address</label>
                <input type="email" name="email" id="email" class="form-control shadow-sm" placeholder="instructor@excelcollege.edu" required>
                <span class="field-error-notice"></span>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-dark">System Security Password</label>
                <input type="password" name="password" id="password" class="form-control shadow-sm" placeholder="Minimum 8 characters" required>
                <span class="field-error-notice"></span>
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" name="teacher_submit" id="submitBtn" class="btn btn-faculty-submit shadow-sm text-uppercase">
                Register Faculty Account <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
            </button>
        </div>
    </form>

    <div class="footer-line-separator text-center">
        <span class="text-muted small">Already registered with an academic account? </span>
        <a href="../login.php?role=teacher" class="text-decoration-none small fw-bold text-primary">Login to Desk</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Interactive Input Structural Inspector
    function inspectFieldInput(inputDom, assessmentRegex, failureString) {
        let textValue = inputDom.val().trim();
        let targetNotice = inputDom.siblings('.field-error-notice');
        
        if (textValue === "") {
            inputDom.removeClass('is-valid is-invalid');
            targetNotice.text("");
            return false;
        }

        if (assessmentRegex.test(textValue)) {
            inputDom.addClass('is-valid').removeClass('is-invalid');
            targetNotice.text("");
            return true;
        } else {
            inputDom.addClass('is-invalid').removeClass('is-valid');
            targetNotice.text(failureString);
            return false;
        }
    }

    // Keypress Field Interceptors
    $('#full_name').on('input', function() {
        inspectFieldInput($(this), /^[a-zA-Z\s\.]{3,50}$/, "Instructor name fields require 3-50 alphabet characters only.");
    });

    $('#email').on('input', function() {
        inspectFieldInput($(this), /^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Please input a valid university email layout.");
    });

    $('#password').on('input', function() {
        inspectFieldInput($(this), /^.{8,}$/, "Passwords require a minimum length of 8 characters.");
    });

    // Dropdown structural assessment triggers
    $('#department, #qualification').on('change', function() {
        let val = $(this).val();
        let targetNotice = $(this).siblings('.field-error-notice');
        if(val !== "") {
            $(this).addClass('is-valid').removeClass('is-invalid');
            targetNotice.text("");
        } else {
            $(this).addClass('is-invalid').removeClass('is-valid');
            targetNotice.text("Please select a valid institutional parameter options.");
        }
    });

    // Form Submission Intercept Gate
    $('#teacherForm').on('submit', function(event) {
        let globalFormState = true;
        
        // Inspect each field layout state dynamically
        $('input, select').each(function() {
            let item = $(this);
            // Skip checking the teacher_id readonly structure field box
            if(item.attr('id') === 'teacher_id') return;

            if (item.hasClass('is-invalid') || item.val().trim() === "") {
                globalFormState = false;
                item.addClass('is-invalid');
                let targetNotice = item.siblings('.field-error-notice');
                if(item.is('select') && item.val() === "") {
                    targetNotice.text("This structural selection options is required.");
                }
            }
        });

        if (!globalFormState) {
            event.preventDefault();
            alert("Please verify all data layouts and fix errors before submitting tracking configurations.");
        }
    });
});
</script>
</body>
</html>