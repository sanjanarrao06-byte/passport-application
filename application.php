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

                            <div class="form-field">
                                <label for="father_name">Father's Name <span class="required">*</span></label>
                                <input type="text" id="father_name" name="father_name" placeholder="Enter father's full name" maxlength="100" autocomplete="off" required>
                                <span class="error-text" id="error-father_name"></span>
                            </div>

                            <div class="form-field">
                                <label for="mother_name">Mother's Name <span class="required">*</span></label>
                                <input type="text" id="mother_name" name="mother_name" placeholder="Enter mother's full name" maxlength="100" autocomplete="off" required>
                                <span class="error-text" id="error-mother_name"></span>
                            </div>

                            <div class="form-field">
                                <span class="field-label">Marital Status <span class="required">*</span></span>
                                <div class="option-group" role="radiogroup" aria-label="Marital Status">
                                    <label class="option-pill" for="marital_single">
                                        <input type="radio" id="marital_single" name="marital_status" value="Single" required>
                                        <span>Single</span>
                                    </label>
                                    <label class="option-pill" for="marital_married">
                                        <input type="radio" id="marital_married" name="marital_status" value="Married" required>
                                        <span>Married</span>
                                    </label>
                                </div>
                                <span class="error-text" id="error-marital_status"></span>
                            </div>

                            <div class="form-field">
                                <label for="place_of_birth">Place of Birth <span class="required">*</span></label>
                                <input type="text" id="place_of_birth" name="place_of_birth" placeholder="Enter place or city of birth" maxlength="100" required>
                                <span class="error-text" id="error-place_of_birth"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 2: Location & Education -->
                    <fieldset class="form-section-box">
                        <legend>2. Location &amp; Education</legend>

                        <div class="form-grid">
                            <div class="form-field">
                                <label for="country">Country <span class="required">*</span></label>
                                <select id="country" name="country" required>
                                    <option value="">Select an option</option>
                                    <option value="India">India</option>
                                    <option value="United States">United States</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="error-text" id="error-country"></span>
                            </div>

                            <div class="form-field">
                                <label for="state">State <span class="required">*</span></label>
                                <select id="state" name="state" required>
                                    <option value="">Select an option</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Telangana">Telangana</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="error-text" id="error-state"></span>
                            </div>

                            <div class="form-field">
                                <label for="district">District <span class="required">*</span></label>
                                <select id="district" name="district" required>
                                    <option value="">Select an option</option>
                                    <option value="Bengaluru Urban">Bengaluru Urban</option>
                                    <option value="Chennai">Chennai</option>
                                    <option value="Hyderabad">Hyderabad</option>
                                    <option value="Mumbai City">Mumbai City</option>
                                    <option value="New Delhi">New Delhi</option>
                                    <option value="Pune">Pune</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="error-text" id="error-district"></span>
                            </div>

                            <div class="form-field">
                                <label for="educational_qualification">Educational Qualification <span class="required">*</span></label>
                                <select id="educational_qualification" name="educational_qualification" required>
                                    <option value="">Select an option</option>
                                    <option value="SSLC">SSLC</option>
                                    <option value="PUC">PUC</option>
                                    <option value="Diploma">Diploma</option>
                                    <option value="Graduate">Graduate</option>
                                    <option value="Postgraduate">Postgraduate</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="error-text" id="error-educational_qualification"></span>
                            </div>

                            <div class="form-field">
                                <label for="place_of_birth_region">Place of Birth Region <span class="required">*</span></label>
                                <select id="place_of_birth_region" name="place_of_birth_region" required>
                                    <option value="">Select an option</option>
                                    <option value="Metropolitan City">Metropolitan City</option>
                                    <option value="Urban Area">Urban Area</option>
                                    <option value="Town">Town</option>
                                    <option value="Village">Village</option>
                                    <option value="Outside India">Outside India</option>
                                </select>
                                <span class="error-text" id="error-place_of_birth_region"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 3: Contact & Address Details -->
                    <fieldset class="form-section-box">
                        <legend>3. Contact &amp; Address Details</legend>
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="email">Email Address <span class="required">*</span></label>
                                <input type="email" id="email" name="email" placeholder="applicant@example.com" maxlength="120" autocomplete="email" required>
                                <span class="error-text" id="error-email"></span>
                            </div>
                            <div class="form-field">
                                <label for="mobile">Mobile Number <span class="required">*</span></label>
                                <input type="tel" id="mobile" name="mobile" placeholder="e.g., 9876543210" maxlength="15" autocomplete="tel" required>
                                <span class="field-hint">Enter a valid 10-digit mobile number.</span>
                                <span class="error-text" id="error-mobile"></span>
                            </div>
                            <div class="form-field">
                                <label for="city">City <span class="required">*</span></label>
                                <input type="text" id="city" name="city" placeholder="e.g., Bengaluru" maxlength="60" required>
                                <span class="error-text" id="error-city"></span>
                            </div>
                            <div class="form-field">
                                <label for="pin_code">Residential PIN Code <span class="required">*</span></label>
                                <input type="text" id="pin_code" name="pin_code" placeholder="6-digit PIN code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required>
                                <span class="error-text" id="error-pin_code"></span>
                            </div>
                            <div class="form-field form-field-full">
                                <div class="label-row">
                                    <label for="address">Present Residential Address <span class="required">*</span></label>
                                    <span class="char-counter" id="address-counter">0 / 250</span>
                                </div>
                                <textarea id="address" name="address" rows="3" maxlength="250" placeholder="House No., Street, Area / Locality" required></textarea>
                                <span class="error-text" id="error-address"></span>
                            </div>
                            <div class="form-field form-field-full">
                                <label for="permanent_address">Permanent Residential Address <span class="required">*</span></label>
                                <textarea id="permanent_address" name="permanent_address" rows="3" maxlength="250" placeholder="Enter your permanent residential address" required></textarea>
                                <span class="error-text" id="error-permanent_address"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 4: Passport Preferences -->
                    <fieldset class="form-section-box">
                        <legend>4. Passport Service Preferences</legend>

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

                            <div class="form-field">
                                <span class="field-label">Passport Service Type <span class="required">*</span></span>
                                <div class="option-group" role="radiogroup" aria-label="Passport Service Type">
                                    <label class="option-pill" for="service_normal">
                                        <input type="radio" id="service_normal" name="passport_service_type" value="Normal" required>
                                        <span>Normal</span>
                                    </label>
                                    <label class="option-pill" for="service_tatkaal">
                                        <input type="radio" id="service_tatkaal" name="passport_service_type" value="Tatkaal" required>
                                        <span>Tatkaal</span>
                                    </label>
                                </div>
                                <span class="error-text" id="error-passport_service_type"></span>
                            </div>

                            <div class="form-field form-field-full">
                                <span class="field-label">Employment Type <span class="required">*</span></span>
                                <div class="option-group" role="radiogroup" aria-label="Employment Type">
                                    <label class="option-pill" for="employment_government"><input type="radio" id="employment_government" name="employment_type" value="Government" required><span>Government</span></label>
                                    <label class="option-pill" for="employment_private"><input type="radio" id="employment_private" name="employment_type" value="Private" required><span>Private</span></label>
                                    <label class="option-pill" for="employment_self"><input type="radio" id="employment_self" name="employment_type" value="Self-employed" required><span>Self-employed</span></label>
                                    <label class="option-pill" for="employment_student"><input type="radio" id="employment_student" name="employment_type" value="Student" required><span>Student</span></label>
                                    <label class="option-pill" for="employment_other"><input type="radio" id="employment_other" name="employment_type" value="Other" required><span>Other</span></label>
                                </div>
                                <span class="error-text" id="error-employment_type"></span>
                            </div>

                            <div class="form-field form-field-full">
                                <label for="reason_for_applying">Reason for Applying for Passport <span class="required">*</span></label>
                                <textarea id="reason_for_applying" name="reason_for_applying" rows="4" maxlength="500" placeholder="Briefly state why you are applying for a passport" required></textarea>
                                <span class="error-text" id="error-reason_for_applying"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 5: Documents & Services -->
                    <fieldset class="form-section-box">
                        <legend>5. Documents &amp; Additional Services</legend>
                        <div class="form-grid">
                            <div class="form-field form-field-full">
                                <span class="field-label">Documents Submitted</span>
                                <div class="checkbox-group">
                                    <label class="check-option"><input type="checkbox" name="documents[]" value="Aadhaar Card"><span>Aadhaar Card</span></label>
                                    <label class="check-option"><input type="checkbox" name="documents[]" value="PAN Card"><span>PAN Card</span></label>
                                    <label class="check-option"><input type="checkbox" name="documents[]" value="Voter ID"><span>Voter ID</span></label>
                                    <label class="check-option"><input type="checkbox" name="documents[]" value="Driving Licence"><span>Driving Licence</span></label>
                                    <label class="check-option"><input type="checkbox" name="documents[]" value="Address Proof"><span>Address Proof</span></label>
                                </div>
                            </div>
                            <div class="form-field form-field-full">
                                <span class="field-label">Additional Services</span>
                                <div class="checkbox-group">
                                    <label class="check-option"><input type="checkbox" name="additional_services[]" value="SMS Updates"><span>SMS Updates</span></label>
                                    <label class="check-option"><input type="checkbox" name="additional_services[]" value="Email Notifications"><span>Email Notifications</span></label>
                                </div>
                            </div>
                            <div class="form-field form-field-full declaration-field">
                                <label class="check-option declaration-option" for="declaration">
                                    <input type="checkbox" id="declaration" name="declaration" value="accepted" required>
                                    <span>I confirm that the information provided is correct and I agree to the terms and conditions. <strong class="required">*</strong></span>
                                </label>
                                <span class="error-text" id="error-declaration"></span>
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
