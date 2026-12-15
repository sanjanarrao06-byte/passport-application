<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online Passport Application Registration Website — Educational Demonstration Portal">
    <title>Online Passport Application Portal | Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="demo-banner">
        <div class="container">
            Educational Demonstration Only — This is a college web development project, not an official government portal.
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">
                <span class="brand-emblem" aria-hidden="true">P</span>
                <span class="brand-title">
                    <strong>Passport Seva Demo</strong>
                    <small>Online Application Registration</small>
                </span>
            </a>

            <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-nav">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Primary Navigation">
                <a href="index.php" class="nav-link active">Home</a>
                <a href="application.php" class="nav-link nav-cta">Apply Now</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero-section">
            <div class="container hero-grid">
                <div class="hero-text">
                    <span class="hero-tag">Assignment 2 • Web Technologies</span>
                    <h1>Online Passport Application Registration</h1>
                    <p class="lead">
                        A clean, responsive demonstration portal for submitting passport application
                        details online. Complete the registration form, validate your entries, and
                        generate a formatted, print-ready application summary.
                    </p>
                    <div class="hero-actions">
                        <a href="application.php" class="btn btn-primary btn-lg">
                            Apply Now &rarr;
                        </a>
                    </div>
                </div>

                <aside class="info-card" aria-label="Application Overview">
                    <h2>Application Process</h2>
                    <ol class="process-list">
                        <li>
                            <strong>1. Fill Applicant Form</strong>
                            <span>Enter personal, contact, and residential details accurately.</span>
                        </li>
                        <li>
                            <strong>2. Choose Passport Options</strong>
                            <span>Select Fresh or Re-issue and 36 or 60 page booklet type.</span>
                        </li>
                        <li>
                            <strong>3. Review &amp; Print Summary</strong>
                            <span>View your formatted confirmation slip and print a copy.</span>
                        </li>
                    </ol>
                </aside>
            </div>
        </section>

        <section class="features-section">
            <div class="container">
                <h2 class="section-title">Portal Highlights</h2>
                <div class="features-grid">
                    <article class="feature-card">
                        <h3>Fresh &amp; Re-issue Support</h3>
                        <p>Supports both first-time passport applicants and existing passport renewal/re-issue requests.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Client &amp; Server Validation</h3>
                        <p>Validates required fields, email formatting, and mobile numbers in JavaScript and PHP.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Printable Summary</h3>
                        <p>Generates a structured navy-and-white confirmation page formatted cleanly for printing.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p><strong>Online Passport Application Registration</strong> — Educational Demonstration Project</p>
            <p>&copy; <?= date('Y') ?> College Programming Assignment 2</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
