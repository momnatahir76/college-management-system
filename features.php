<?php
/**
 * College Management System - Public Features & Academics Page Redesign
 */
include "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academics & Campus Features | Excel College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/public_theme.css">
    <style>
        .features-hero-banner {
            padding: 160px 0 80px 0;
            background: linear-gradient(rgba(10, 25, 47, 0.8), rgba(10, 25, 47, 0.85)), 
                        url('https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <?php include "includes/public_header.php"; ?>

    <section class="features-hero-banner text-center">
        <div class="container">
            <span class="badge bg-warning text-dark px-3 py-2 fw-bold mb-3" style="font-size: 11px; text-transform: uppercase;">Campus Life</span>
            <h1 class="display-5 fw-extrabold text-white mb-2">Academics & Digital Toolkits</h1>
            <p class="text-white-50 mx-auto small" style="max-width: 600px;">
                Discover how our robust platform bridges the gap between traditional lectures and modern student resource management.
            </p>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="campus-image-card">
                        <div class="card-img-wrapper" style="height:180px;">
                            <img src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=500&q=80" alt="Homework Management">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold text-dark mb-2" style="font-size:15px;"><i class="fa-solid fa-book-open text-primary me-2"></i> Assignments & Handouts</h5>
                            <p class="small text-text-light mb-0">Students can pull up daily homework tasks, reference materials, and evaluation rubrics uploaded straight by their course instructors.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="campus-image-card">
                        <div class="card-img-wrapper" style="height:180px;">
                            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=500&q=80" alt="Grading Report Cards">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold text-dark mb-2" style="font-size:15px;"><i class="fa-solid fa-square-poll-vertical text-primary me-2"></i> Terminal Performance Cards</h5>
                            <p class="small text-text-light mb-0">Transparent tracking engines that securely compile session scores, exam distributions, and semester GPA reports directly into profiles.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="campus-image-card">
                        <div class="card-img-wrapper" style="height:180px;">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=500&q=80" alt="Announcements Notice Board">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold text-dark mb-2" style="font-size:15px;"><i class="fa-solid fa-bullhorn text-primary me-2"></i> Real-time Notice System</h5>
                            <p class="small text-text-light mb-0">Instantly broadcasts critical campus announcements, calendar shifts, holiday reports, and urgent student notifications.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/public_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>