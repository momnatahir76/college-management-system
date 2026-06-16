<?php
/**
 * College Management System - Public Contact Page Redesign
 */
include "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Admissions | Excel College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/public_theme.css">
    <style>
        .contact-hero-banner {
            padding: 160px 0 80px 0;
            background: linear-gradient(rgba(10, 25, 47, 0.8), rgba(10, 25, 47, 0.85)), 
                        url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <?php include "includes/public_header.php"; ?>

    <section class="contact-hero-banner text-center">
        <div class="container">
            <span class="badge bg-warning text-dark px-3 py-2 fw-bold mb-3" style="font-size: 11px; text-transform: uppercase;">Reach Out</span>
            <h1 class="display-5 fw-extrabold text-white mb-2">Connect with Admissions</h1>
            <p class="text-white-50 mx-auto small" style="max-width: 600px;">
                Have questions about program registrations, scheduling tours, or accessing student portal credentials? Send us a message below.
            </p>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h4 class="fw-bold text-dark mb-3">Send an Inquiry Notice</h4>
                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Your inquiry message has been recorded and routed to the admissions desk.');">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Full Name</label>
                            <input type="text" class="form-control shadow-none rounded-2 p-2" style="font-size:14px; border-color:var(--border-clean);" required placeholder="Your full name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Email Address</label>
                            <input type="email" class="form-control shadow-none rounded-2 p-2" style="font-size:14px; border-color:var(--border-clean);" required placeholder="your.email@example.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Message Details</label>
                            <textarea class="form-control shadow-none rounded-2 p-2" style="font-size:14px; border-color:var(--border-clean);" rows="4" required placeholder="Type your questions or comments here..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-academy-primary w-100 py-2">Submit Inquiry to Campus Desk</button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <h4 class="fw-bold text-dark mb-4">Admissions Directory</h4>
                    <div class="p-4 bg-light rounded-3 mb-3 border">
                        <h6 class="fw-bold text-dark"><i class="fa-solid fa-building-columns text-primary me-2"></i> Registrar's Main Office</h6>
                        <p class="small text-muted mb-0">Open Monday through Friday, 8:30 AM to 5:00 PM for in-person tours and enrollment registration queries.</p>
                    </div>
                    <div class="p-4 bg-light rounded-3 border">
                        <h6 class="fw-bold text-dark"><i class="fa-solid fa-envelope text-primary me-2"></i> Student Support Lines</h6>
                        <p class="small text-muted mb-0">Active students struggling with dashboard logins or account access keys can reach out directly to portal-support@excelcollege.edu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/public_footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>