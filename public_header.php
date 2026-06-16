<?php
/**
 * College Management System - Public Navigation Header Component with Adaptive Role Modal
 */
$active_script = basename($_SERVER['PHP_SELF']);
?>
<style>
    .header-navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-bottom: 1px solid var(--border-clean);
        z-index: 1050;
        transition: all 0.3s ease;
    }
    
    .nav-branding-title {
        font-weight: 800;
        font-size: 18px;
        color: var(--academy-navy);
        letter-spacing: -0.3px;
    }

    .academy-nav-link {
        color: var(--text-dark) !important;
        font-weight: 500;
        font-size: 14.5px;
        padding: 10px 18px !important;
        transition: all 0.2s ease;
    }

    .academy-nav-link:hover, .academy-nav-link.page-active {
        color: var(--academy-blue) !important;
    }

    @media (max-width: 991.98px) {
        .header-navbar { background: #ffffff; backdrop-filter: none; }
        .menu-action-holder { margin-top: 12px; padding-left: 18px; flex-direction: row !important; }
    }
</style>

<nav class="navbar navbar-expand-lg header-navbar py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index2.php">
            <div class="logo-crest">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <span class="nav-branding-title">Excel College</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#universityMenu" aria-controls="universityMenu" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars text-dark" style="font-size: 20px;"></i>
        </button>

        <div class="collapse navbar-collapse" id="universityMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link academy-nav-link <?php echo ($active_script == 'index2.php') ? 'page-active' : ''; ?>" href="index2.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link academy-nav-link <?php echo ($active_script == 'about.php') ? 'page-active' : ''; ?>" href="about.php">About College</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link academy-nav-link <?php echo ($active_script == 'features.php') ? 'page-active' : ''; ?>" href="features.php">Academics & Features</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link academy-nav-link <?php echo ($active_script == 'contact.php') ? 'page-active' : ''; ?>" href="contact.php">Contact Us</a>
                </li>
            </ul>
            
            <div class="menu-action-holder ms-lg-3 d-flex flex-column flex-lg-row gap-2">
                <button type="button" class="btn btn-link text-decoration-none text-dark fw-semibold px-3" style="font-size: 14.5px;" data-bs-toggle="modal" data-bs-target="#gatewayPortalModal" data-auth-mode="login">
                    Sign In
                </button>
                <button type="button" class="btn btn-academy-primary py-2 px-3 d-inline-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#gatewayPortalModal" data-auth-mode="signup">
                    <span>Create Account</span>
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="modal fade glass-auth-modal" id="gatewayPortalModal" tabindex="-1" aria-labelledby="gatewayPortalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0 pt-4 px-4 position-relative">
                <div class="text-center w-100 mt-2">
                    <h4 class="fw-extrabold text-dark mb-1" id="authModalMainTitle">Select Your Portal Hub</h4>
                    <p class="text-muted small mb-0" id="authModalSubtitle">Choose an option below to proceed securely</p>
                </div>
                <button type="button" class="btn-close position-absolute shadow-none" style="top: 24px; right: 24px;" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="row g-3">
                    
                    <div class="col-sm-6 col-md-3">
                        <a href="#" id="routeAdminBtn" class="role-selection-card">
                            <div class="role-icon-avatar"><i class="fa-solid fa-user-shield"></i></div>
                            <h6 class="role-card-title">Admin</h6>
                            <p class="role-card-subtitle">Campus Controls</p>
                        </a>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <a href="#" id="routeTeacherBtn" class="role-selection-card">
                            <div class="role-icon-avatar"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <h6 class="role-card-title">Faculty</h6>
                            <p class="role-card-subtitle">Classroom Desks</p>
                        </a>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <a href="#" id="routeStudentBtn" class="role-selection-card">
                            <div class="role-icon-avatar"><i class="fa-solid fa-user-graduate"></i></div>
                            <h6 class="role-card-title">Student</h6>
                            <p class="role-card-subtitle">Learning Space</p>
                        </a>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <a href="#" id="routeParentBtn" class="role-selection-card">
                            <div class="role-icon-avatar"><i class="fa-solid fa-users-viewfinder"></i></div>
                            <h6 class="role-card-title">Parent</h6>
                            <p class="role-card-subtitle">Guardian Hub</p>
                        </a>
                    </div>

                </div>
            </div>
            <div class="modal-footer border-0 pb-4 justify-content-center">
                <small class="text-muted">Protected by Excel Institutional Authentication Core.</small>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalElement = document.getElementById('gatewayPortalModal');
    
    modalElement.addEventListener('show.bs.modal', function (event) {
        var anchorButton = event.relatedTarget;
        var modeType = anchorButton.getAttribute('data-auth-mode');
        
        var mainTitle = document.getElementById('authModalMainTitle');
        var subtitle = document.getElementById('authModalSubtitle');
        
        var adminTarget = document.getElementById('routeAdminBtn');
        var teacherTarget = document.getElementById('routeTeacherBtn');
        var studentTarget = document.getElementById('routeStudentBtn');
        var parentTarget = document.getElementById('routeParentBtn');
        
        if (modeType === 'signup') {
            mainTitle.textContent = "Create Your Campus Account";
            subtitle.textContent = "Select your specific registration class below";
            
            adminTarget.setAttribute('href', 'registration/admin_signup.php');
            teacherTarget.setAttribute('href', 'registration/teacher_signup.php');
            studentTarget.setAttribute('href', 'registration/student_signup.php');
            parentTarget.setAttribute('href', 'registration/parent_signup.php');
        } else {
            mainTitle.textContent = "Sign In to Your Portal Hub";
            subtitle.textContent = "Select your workspace assignment profile to proceed";
            
            adminTarget.setAttribute('href', 'login.php?role=admin');
            teacherTarget.setAttribute('href', 'login.php?role=teacher');
            studentTarget.setAttribute('href', 'login.php?role=student');
            parentTarget.setAttribute('href', 'login.php?role=parent');
        }
    });
});
</script>