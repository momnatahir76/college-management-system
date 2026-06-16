<?php
/**
 * College Management System - Public Layout Footer Component
 */
?>
<style>
    .academy-footer {
        background-color: var(--academy-navy);
        color: #94a3b8;
        padding: 80px 0 30px 0;
    }
    
    .footer-heading-text {
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 24px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .footer-link-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-link-list li {
        margin-bottom: 12px;
    }

    .footer-link-list a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .footer-link-list a:hover {
        color: var(--academy-gold);
        padding-left: 4px;
    }

    .social-circular-badge {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .social-circular-badge:hover {
        background-color: var(--academy-blue);
        transform: translateY(-2px);
    }

    .footer-divider-line {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        margin-top: 50px;
        padding-top: 30px;
        font-size: 13px;
    }
</style>

<footer class="academy-footer">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="logo-crest" style="width:34px; height:34px; font-size:14px;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="text-white fw-bold h5 mb-0">Excel College</span>
                </div>
                <p class="small pe-lg-4">
                    Empowering scholars, inspiring discovery, and fostering leadership within a digitally unified academic campus network.
                </p>
                <div class="d-flex gap-2 mt-4">
                    <a href="#" class="social-circular-badge"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-circular-badge"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-circular-badge"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading-text">Campus Navigation</h6>
                <ul class="footer-link-list">
                    <li><a href="index2.php">Home Base</a></li>
                    <li><a href="about.php">About College</a></li>
                    <li><a href="features.php">Academics Hub</a></li>
                    <li><a href="contact.php">Contact Desk</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading-text">Portal Gateways</h6>
                <ul class="footer-link-list">
                    <li><a href="login.php">Administration Portal</a></li>
                    <li><a href="login.php">Faculty Classroom Desk</a></li>
                    <li><a href="login.php">Student Workspace</a></li>
                    <li><a href="login.php">Parent Communication Hub</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="footer-heading-text">Campus Information</h6>
                <ul class="footer-link-list" style="font-size: 14px;">
                    <li class="d-flex align-items-start gap-3 text-muted mb-2">
                        <i class="fa-solid fa-map-location-dot mt-1 text-white" style="width: 14px;"></i>
                        <span>University Square, Academic Avenue, Campus Block C</span>
                    </li>
                    <li class="d-flex align-items-center gap-3 text-muted mb-2">
                        <i class="fa-solid fa-phone-volume text-white" style="width: 14px;"></i>
                        <span>+1 (555) 876-5432</span>
                    </li>
                    <li class="d-flex align-items-center gap-3 text-muted">
                        <i class="fa-solid fa-envelope-open text-white" style="width: 14px;"></i>
                        <span>admissions@excelcollege.edu</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="footer-divider-line d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
            <div>
                &copy; 2026 Excel College Institutional Portal. Engineered for Academic Performance.
            </div>
            <div class="d-flex gap-3">
                <a href="#" class="text-decoration-none text-muted small hover:text-white">Campus Privacy Statement</a>
                <a href="#" class="text-decoration-none text-muted small hover:text-white">Student Code of Conduct</a>
            </div>
        </div>
    </div>
</footer>