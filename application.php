<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Passport Application Form — Educational Demonstration Portal">
    <title>Passport Application Form | Passport Seva Demo</title>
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
                <a href="index.php" class="nav-link">Home</a>
                <a href="application.php" class="nav-link active nav-cta">Apply Now</a>
            </nav>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            <div class="form-card">
                <div class="form-card-header">
                    <div>
                        <h1>Passport Application Form</h1>
                        <p>Complete all mandatory fields marked with <span class="required">*</span> and submit.</p>
                    </div>
                    <div class="progress-box" aria-live="polite">
                        <div class="progress-top">
                            <span>Form Completion</span>
                            <strong id="progress-percent">0%</strong>
                        </div>
                        <div class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progress-track">
                            <div class="progress-fill" id="progress-fill"></div>
                        </div>
                    </div>
                </div>

                <div class="alert-error hidden" id="form-error-banner" role="alert" aria-live="assertive">
                    <strong>Please correct the following errors before submitting:</strong>
                    <ul id="form-error-list"></ul>
                </div>

                <form id="passport-form" action="success.php" method="POST" novalidate>
                    <!-- Section 1: Personal Information -->
                    <fieldset class="form-section-box">
                        <legend>1. Personal Information</legend>

                        <div class="form-grid">
                            <div class="form-field form-field-full">
                                <label for="full_name">Full Name <span class="required">*</span></label>
                                <input
                                    type="text"
                                    id="full_name"
                                    name="full_name"
                                    placeholder="Enter your full name as per official records"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                >
                                <span class="error-text" id="error-full_name"></span>
                            </div>

                            <div class="form-field">
                                <div class="label-row">
                                    <label for="dob">Date of Birth <span class="required">*</span></label>
                                    <span class="age-badge hidden" id="age-badge"></span>
                                </div>
                                <input
                                    type="date"
                                    id="dob"
                                    name="dob"
                                    min="1920-01-01"
                                    max="<?= date('Y-m-d') ?>"
                                    required
                                >
                                <span class="error-text" id="error-dob"></span>
                            </div>

                            <div class="form-field">
                                <span class="field-label">Gender <span class="required">*</span></span>
                                <div class="option-group" role="radiogroup" aria-label="Gender">
                                    <label class="option-pill" for="gender_male">
                                        <input type="radio" id="gender_male" name="gender" value="Male" required>
                                        <span>Male</span>
                                    </label>
                                    <label class="option-pill" for="gender_female">
                                        <input type="radio" id="gender_female" name="gender" value="Female" required>
                                        <span>Female</span>
                                    </label>
                                    <label class="option-pill" for="gender_other">
                                        <input type="radio" id="gender_other" name="gender" value="Other" required>
                                        <span>Other</span>
                                    </label>
                                </div>
                                <span class="error-text" id="error-gender"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 2: Contact & Address Details -->
                    <fieldset class="form-section-box">
                        <legend>2. Contact &amp; Residential Details</legend>

                        <div class="form-grid">
                            <div class="form-field">
                                <label for="email">Email Address <span class="required">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="applicant@example.com"
                                    maxlength="120"
                                    autocomplete="email"
                                    required
                                >
                                <span class="error-text" id="error-email"></span>
                            </div>

                            <div class="form-field">
                                <label for="mobile">Mobile Number <span class="required">*</span></label>
                                <input
                                    type="tel"
                                    id="mobile"
                                    name="mobile"
                                    placeholder="e.g., 9876543210"
                                    maxlength="15"
                                    autocomplete="tel"
                                    required
                                >
                                <span class="field-hint">Enter a valid 10-digit mobile number.</span>
                                <span class="error-text" id="error-mobile"></span>
                            </div>

                            <div class="form-field form-field-full">
                                <div class="label-row">
                                    <label for="address">Residential Address <span class="required">*</span></label>
                                    <span class="char-counter" id="address-counter">0 / 250</span>
                                </div>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    maxlength="250"
                                    placeholder="House No., Street, Area / Locality"
                                    required
                                ></textarea>
                                <span class="error-text" id="error-address"></span>
                            </div>

                            <div class="form-field">
                                <label for="city">City <span class="required">*</span></label>
                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    placeholder="e.g., Bengaluru"
                                    maxlength="60"
                                    required
                                >
                                <span class="error-text" id="error-city"></span>
                            </div>

                            <div class="form-field">
                                <label for="state">State <span class="required">*</span></label>
                                <input
                                    type="text"
                                    id="state"
                                    name="state"
                                    placeholder="e.g., Karnataka"
                                    maxlength="60"
                                    required
                                >
                                <span class="error-text" id="error-state"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 3: Passport Preferences -->
                    <fieldset class="form-section-box">
                        <legend>3. Passport Service Preferences</legend>

                        <div class="form-grid">
                            <div class="form-field">
                                <span class="field-label">Application Type <span class="required">*</span></span>
                                <div class="option-group" role="radiogroup" aria-label="Application Type">
                                    <label class="option-pill" for="app_fresh">
                                        <input type="radio" id="app_fresh" name="application_type" value="Fresh" required>
                                        <span>Fresh</span>
                                    </label>
                                    <label class="option-pill" for="app_reissue">
                                        <input type="radio" id="app_reissue" name="application_type" value="Re-issue" required>
                                        <span>Re-issue</span>
                                    </label>
                                </div>
                                <span class="helper-note hidden" id="app-type-note"></span>
                                <span class="error-text" id="error-application_type"></span>
                            </div>

                            <div class="form-field">
                                <span class="field-label">Passport Type <span class="required">*</span></span>
                                <div class="option-group" role="radiogroup" aria-label="Passport Type">
                                    <label class="option-pill" for="pages_36">
                                        <input type="radio" id="pages_36" name="passport_type" value="36 Pages" required>
                                        <span>36 Pages</span>
                                    </label>
                                    <label class="option-pill" for="pages_60">
                                        <input type="radio" id="pages_60" name="passport_type" value="60 Pages" required>
                                        <span>60 Pages</span>
                                    </label>
                                </div>
                                <span class="helper-note hidden" id="passport-type-note"></span>
                                <span class="error-text" id="error-passport_type"></span>
                            </div>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary" id="reset-btn">Reset Form</button>
                        <button type="submit" class="btn btn-primary btn-lg" id="submit-btn">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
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
