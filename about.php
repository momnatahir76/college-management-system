<?php
/**
 * College Management System - Public About Page Redesign
 */
include "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Our History | Excel College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/public_theme.css">
    <style>
        .about-hero-banner {
            padding: 160px 0 80px 0;
            background: linear-gradient(rgba(10, 25, 47, 0.8), rgba(10, 25, 47, 0.85)), 
                        url('https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <?php include "includes/public_header.php"; ?>

    <section class="about-hero-banner text-center">
        <div class="container">
            <span class="badge bg-warning text-dark px-3 py-2 fw-bold mb-3" style="font-size: 11px; text-transform: uppercase;">Our Heritage</span>
            <h1 class="display-5 fw-extrabold text-white mb-2">Cultivating Wisdom & Character</h1>
            <p class="text-white-50 mx-auto small" style="max-width: 600px;">
                Learn more about our dedication to holistic education, student growth, and modern learning infrastructure.
            </p>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-md-6">
                    <h3 class="fw-bold text-navy mb-3">Our Core Academic Philosophy</h3>
                    <p class="text-muted small" style="line-height: 1.8;">
                        Excel College was established with a vision to merge classical academic rigor with the evolving needs of the modern workforce. We believe that true learning takes place when students are equipped with actionable knowledge and parents remain closely connected to their progress.
                    </p>
                    <p class="text-muted small" style="line-height: 1.8;">
                        Our campus portal ensures full transparency, allowing our faculty to focus deeply on student engagement, class performance analytics, and structured mentorship.
                    </p>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80" alt="Active Classroom" class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/public_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>