<?php
/**
 * College Management System - Public Campus Homepage Base
 * Links shared UI components and displays real dynamic university metric indexes.
 */
include "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excel College | Welcome to Our Campus Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/public_theme.css">
    
    <style>
        /* Immersive University Hero Layout */
        .university-hero {
            padding: 180px 0 120px 0;
            background: linear-gradient(rgba(10, 25, 47, 0.75), rgba(10, 25, 47, 0.85)), 
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
        }

        /* Institutional Quick Info Ribbon */
        .campus-stats-ribbon {
            background-color: var(--academy-navy);
            border-bottom: 4px solid var(--academy-gold);
            padding: 35px 0;
            color: #ffffff;
        }
        .stat-number { font-size: 36px; font-weight: 800; color: var(--academy-gold); }
        .stat-desc { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }

        /* Testimonial Quote Blocks */
        .testimonial-card {
            background: var(--bg-light);
            border-radius: var(--radius-campus);
            padding: 30px;
            border-left: 4px solid var(--academy-blue);
            height: 100%;
        }

        /* CTA Enrollment Area Frame */
        .enrollment-cta-banner {
            background: linear-gradient(135deg, var(--academy-blue), var(--academy-navy));
            border-radius: var(--radius-campus);
            padding: 60px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
    </style>
</head>
<body>

    <?php include "includes/public_header.php"; ?>

    <header class="university-hero text-center text-lg-start">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2 fw-bold mb-3" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Admissions Open &bull; 2026 Academic Year</span>
                    <h1 class="display-4 fw-extrabold text-white mb-3" style="line-height: 1.2; letter-spacing: -1px;">
                        Inspiring Bright Minds, Shaping Tomorrow's Leaders.
                    </h1>
                    <p class="lead text-white-50 mb-4" style="font-size: 16px; line-height: 1.7;">
                        Welcome to Excel College. Discover a premium modern learning space built to deliver academic excellence, robust digital resources, and seamless communication across our entire community.
                    </p>
                    
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                        <button type="button" class="btn btn-academy-primary bg-warning text-dark border-0 px-4 py-2" data-bs-toggle="modal" data-bs-target="#gatewayPortalModal" data-auth-mode="signup">
                            Get Started
                        </button>
                        <button type="button" class="btn btn-outline-light px-4 py-2" style="border-radius: var(--radius-campus); font-weight: 600; font-size: 14px;" data-bs-toggle="modal" data-bs-target="#gatewayPortalModal" data-auth-mode="login">
                            Access Portal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="campus-stats-ribbon text-center">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-number">
                        <?php 
                        $res1 = mysqli_query($conn, "SELECT id FROM students");
                        echo $res1 ? mysqli_num_rows($res1) : "1,250";
                        ?>
                    </div>
                    <div class="stat-desc">Active Enrolled Scholars</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">
                        <?php 
                        $res2 = mysqli_query($conn, "SELECT id FROM teachers");
                        echo $res2 ? mysqli_num_rows($res2) : "85";
                        ?>
                    </div>
                    <div class="stat-desc">Distinguished Professors</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">
                        <?php 
                        $res3 = mysqli_query($conn, "SELECT DISTINCT subject_name FROM teacher_subjects");
                        echo $res3 ? mysqli_num_rows($res3) : "42";
                        ?>
                    </div>
                    <div class="stat-desc">Accredited Sub-Courses</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">98%</div>
                    <div class="stat-desc">Graduation Success Rate</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=600&q=80" alt="Students on Campus" class="img-fluid rounded-3 shadow-lg" style="width: 100%; max-height: 400px; object-fit: cover;">
                        <div class="bg-warning position-absolute p-3 rounded shadow d-none d-sm-block" style="bottom:-20px; right:-20px; max-width: 200px;">
                            <h6 class="fw-bold text-dark mb-1">Founded in 1998</h6>
                            <p class="small text-dark mb-0 style-line-height">Nearly three decades of academic heritage.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="academy-badge">About Our Institution</span>
                    <h2 class="fw-bold text-navy mb-3" style="font-size: 30px;">A Vibrant Legacy of Learning and Personal Growth</h2>
                    <p class="text-muted small mb-3">
                        At Excel College, we provide an environment focused on building practical knowledge, creative critical thinking, and character. Our faculty balances rigorous lecture-room theories with hands-on lab milestones.
                    </p>
                    <p class="text-muted small mb-4">
                        Through our custom student management dashboard systems, guardians stay actively linked with real attendance records, grading history sheets, and straightforward communication lines with advisors.
                    </p>
                    <a href="about.php" class="btn btn-academy-secondary">Read More About Us</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light border-top border-bottom">
        <div class="container">
            <div class="section-title-block">
                <span class="academy-badge">Campus Infrastructure</span>
                <h2>Integrated Portal Features</h2>
                <p class="text-muted small">Explore the digital workspaces engineered to unite our complete campus community.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="campus-image-card">
                        <div class="card-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=500&q=80" alt="Faculty Desk">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-2" style="font-size: 16px;"><i class="fa-solid fa-chalkboard-user text-primary me-2"></i> Faculty Classroom Desks</h5>
                            <p class="small text-muted mb-0">Instructors can log classroom attendance sheets, process course marks files, and handle parent messages seamlessly.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="campus-image-card">
                        <div class="card-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=500&q=80" alt="Student Panel">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-2" style="font-size: 16px;"><i class="fa-solid fa-user-graduate text-primary me-2"></i> Student Learning Centers</h5>
                            <p class="small text-muted mb-0">Scholars can monitor daily attendance matrices, check final grade status points, and check posted notices instantly.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="campus-image-card">
                        <div class="card-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1609234656388-0ff363383899?auto=format&fit=crop&w=500&q=80" alt="Parent Hub">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-2" style="font-size: 16px;"><i class="fa-solid fa-hands-holding-child text-primary me-2"></i> Parent & Guardian Hubs</h5>
                            <p class="small text-muted mb-0">Enables parents to track their child's academic growth patterns and text directly with active department teachers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="section-title-block">
                <span class="academy-badge">Student Voices</span>
                <h2>What Our Community Says</h2>
                <p class="text-muted small">Real feedback gathered from our active students and connected parent groups.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="testimonial-card">
                        <p class="small italic text-muted mb-3">
                            "The student workspace platform made tracking my lesson schedules and assignment handouts simple. I always see exactly where I stand in my grades portfolio across the semesters."
                        </p>
                        <h6 class="fw-bold text-dark mb-1">Sarah Jenkins</h6>
                        <small class="text-primary fw-medium" style="font-size: 12px;">Computer Science Undergrad</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testimonial-card">
                        <p class="small italic text-muted mb-3">
                            "Being able to text my daughter's math teacher directly through the Parent Message box cleared up so much confusion. The attendance matrix view updates live, which keeps us fully informed."
                        </p>
                        <h6 class="fw-bold text-dark mb-1">Robert Vance</h6>
                        <small class="text-primary fw-medium" style="font-size: 12px;">Parent of Sophomore Student</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5 mb-4">
        <div class="container">
            <div class="enrollment-cta-banner text-center text-lg-start">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h3 class="fw-bold text-white mb-2" style="font-size: 28px;">Ready to Join Our Academic Family?</h3>
                        <p class="text-white-50 small mb-0" style="max-width: 600px;">
                            Reach out to our admissions department to map your target study track, tour the central lecture blocks, or register your system credentials profile.
                        </p>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <a href="contact.php" class="btn btn-warning text-dark font-weight-bold px-4 py-3 shadow-sm" style="border-radius: var(--radius-campus); font-weight:700;">Connect with Admissions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/public_footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>