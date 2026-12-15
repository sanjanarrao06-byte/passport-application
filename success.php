<?php
declare(strict_types=1);

/**
 * Escapes output safely to prevent HTML injection (XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Returns string length safely even without mbstring.
 */
function textLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Trims and normalizes internal whitespace.
 */
function cleanInput(?string $value): string
{
    return (string) preg_replace('/\s+/', ' ', trim((string) ($value ?? '')));
}

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];
$application = [];

if ($isPost) {
    $fullName        = cleanInput($_POST['full_name'] ?? '');
    $fatherName      = cleanInput($_POST['father_name'] ?? '');
    $motherName      = cleanInput($_POST['mother_name'] ?? '');
    $dob             = trim((string) ($_POST['dob'] ?? ''));
    $gender          = trim((string) ($_POST['gender'] ?? ''));
    $maritalStatus   = trim((string) ($_POST['marital_status'] ?? ''));
    $placeOfBirth    = cleanInput($_POST['place_of_birth'] ?? '');
    $country         = trim((string) ($_POST['country'] ?? ''));
    $state           = trim((string) ($_POST['state'] ?? ''));
    $district        = trim((string) ($_POST['district'] ?? ''));
    $qualification   = trim((string) ($_POST['educational_qualification'] ?? ''));
    $placeOfBirthRegion = trim((string) ($_POST['place_of_birth_region'] ?? ''));
    $email           = trim((string) ($_POST['email'] ?? ''));
    $mobile          = cleanInput($_POST['mobile'] ?? '');
    $address         = trim((string) ($_POST['address'] ?? ''));
    $permanentAddress = trim((string) ($_POST['permanent_address'] ?? ''));
    $city            = cleanInput($_POST['city'] ?? '');
    $pinCode         = trim((string) ($_POST['pin_code'] ?? ''));
    $applicationType = trim((string) ($_POST['application_type'] ?? ''));
    $passportType    = trim((string) ($_POST['passport_type'] ?? ''));
    $passportServiceType = trim((string) ($_POST['passport_service_type'] ?? ''));
    $employmentType  = trim((string) ($_POST['employment_type'] ?? ''));
    $reasonForApplying = cleanInput($_POST['reason_for_applying'] ?? '');
    $documents       = is_array($_POST['documents'] ?? null) ? $_POST['documents'] : [];
    $additionalServices = is_array($_POST['additional_services'] ?? null) ? $_POST['additional_services'] : [];
    $declaration     = trim((string) ($_POST['declaration'] ?? ''));

    // 1. Full Name
    if ($fullName === '') {
        $errors[] = 'Full Name is required.';
    } elseif (textLength($fullName) < 2 || textLength($fullName) > 100 || !preg_match("/^[A-Za-z\s.'-]+$/", $fullName)) {
        $errors[] = 'Please enter a valid Full Name (letters, spaces, periods, hyphens, and apostrophes only).';
    }

    if ($fatherName === '' || textLength($fatherName) < 2 || textLength($fatherName) > 100 || !preg_match("/^[A-Za-z\s.'-]+$/", $fatherName)) {
        $errors[] = 'Please enter a valid Father\'s Name.';
    }
    if ($motherName === '' || textLength($motherName) < 2 || textLength($motherName) > 100 || !preg_match("/^[A-Za-z\s.'-]+$/", $motherName)) {
        $errors[] = 'Please enter a valid Mother\'s Name.';
    }

    // 2. Date of Birth
    $formattedDob = $dob;
    if ($dob === '') {
        $errors[] = 'Date of Birth is required.';
    } else {
        $dobObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
        $dateErr = DateTimeImmutable::getLastErrors();
        $hasWarnings = is_array($dateErr) && ($dateErr['warning_count'] > 0 || $dateErr['error_count'] > 0);
        if (!$dobObj || $hasWarnings || $dobObj->format('Y-m-d') !== $dob) {
            $errors[] = 'Please enter a valid Date of Birth.';
        } else {
            $today = new DateTimeImmutable('today');
            if ($dobObj > $today) {
                $errors[] = 'Date of Birth cannot be in the future.';
            } elseif ($dobObj->diff($today)->y > 120) {
                $errors[] = 'Please enter a realistic Date of Birth.';
            } else {
                $formattedDob = $dobObj->format('d M Y');
            }
        }
    }

    // 3. Gender
    $allowedGenders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Please select a valid Gender.';
    }
    if (!in_array($maritalStatus, ['Single', 'Married'], true)) {
        $errors[] = 'Please select a valid Marital Status.';
    }
    if ($placeOfBirth === '' || textLength($placeOfBirth) < 2 || textLength($placeOfBirth) > 100) {
        $errors[] = 'Please enter a valid Place of Birth.';
    }

    $allowedCountries = ['India', 'United States', 'United Kingdom', 'Canada', 'Australia', 'Other'];
    $allowedStates = ['Andhra Pradesh', 'Delhi', 'Karnataka', 'Kerala', 'Maharashtra', 'Tamil Nadu', 'Telangana', 'Uttar Pradesh', 'West Bengal', 'Other'];
    $allowedDistricts = ['Bengaluru Urban', 'Chennai', 'Hyderabad', 'Mumbai City', 'New Delhi', 'Pune', 'Other'];
    $allowedQualifications = ['SSLC', 'PUC', 'Diploma', 'Graduate', 'Postgraduate', 'Other'];
    $allowedBirthRegions = ['Metropolitan City', 'Urban Area', 'Town', 'Village', 'Outside India'];
    if (!in_array($country, $allowedCountries, true)) $errors[] = 'Please select a valid Country.';
    if (!in_array($state, $allowedStates, true)) $errors[] = 'Please select a valid State.';
    if (!in_array($district, $allowedDistricts, true)) $errors[] = 'Please select a valid District.';
    if (!in_array($qualification, $allowedQualifications, true)) $errors[] = 'Please select a valid Educational Qualification.';
    if (!in_array($placeOfBirthRegion, $allowedBirthRegions, true)) $errors[] = 'Please select a valid Place of Birth Region.';

    // 4. Email
    if ($email === '' || textLength($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid Email address.';
    }

    // 5. Mobile Number
    if ($mobile === '' || !preg_match('/^[0-9+\-\s()]+$/', $mobile)) {
        $errors[] = 'Please enter a valid Mobile Number.';
    } else {
        $digits = (string) preg_replace('/\D/', '', $mobile);
        if (strlen($digits) < 10 || strlen($digits) > 15 || preg_match('/^0+$/', $digits)) {
            $errors[] = 'Mobile Number must contain between 10 and 15 valid digits.';
        }
    }

    // 6. Address
    if ($address === '' || textLength($address) < 5 || textLength($address) > 250) {
        $errors[] = 'Present Residential Address must be between 5 and 250 characters.';
    }
    if ($permanentAddress === '' || textLength($permanentAddress) < 5 || textLength($permanentAddress) > 250) {
        $errors[] = 'Permanent Residential Address must be between 5 and 250 characters.';
    }
    if (!preg_match('/^[0-9]{6}$/', $pinCode)) {
        $errors[] = 'Residential PIN Code must contain exactly 6 digits.';
    }

    // 7. City
    if ($city === '' || textLength($city) < 2 || textLength($city) > 60) {
        $errors[] = 'Please enter a valid City name.';
    }

    // 9. Application Type
    if (!in_array($applicationType, ['Fresh', 'Re-issue'], true)) {
        $errors[] = 'Please select a valid Application Type (Fresh or Re-issue).';
    }

    // 10. Passport Type
    if (!in_array($passportType, ['36 Pages', '60 Pages'], true)) {
        $errors[] = 'Please select a valid Passport Type (36 Pages or 60 Pages).';
    }
    if (!in_array($passportServiceType, ['Normal', 'Tatkaal'], true)) {
        $errors[] = 'Please select a valid Passport Service Type (Normal or Tatkaal).';
    }
    if (!in_array($employmentType, ['Government', 'Private', 'Self-employed', 'Student', 'Other'], true)) {
        $errors[] = 'Please select a valid Employment Type.';
    }
    if ($reasonForApplying === '' || textLength($reasonForApplying) > 500) {
        $errors[] = 'Please enter a valid Reason for Applying (maximum 500 characters).';
    }
    if ($declaration !== 'accepted') {
        $errors[] = 'You must accept the declaration to submit the application.';
    }

    $allowedDocuments = ['Aadhaar Card', 'PAN Card', 'Voter ID', 'Driving Licence', 'Address Proof'];
    $allowedServices = ['SMS Updates', 'Email Notifications'];
    $documents = array_values(array_intersect($allowedDocuments, array_map('strval', $documents)));
    $additionalServices = array_values(array_intersect($allowedServices, array_map('strval', $additionalServices)));

    if (empty($errors)) {
        $application = [
            'reference_no'     => sprintf('PSP-%s-%06d', date('Y'), random_int(100000, 999999)),
            'submitted_at'     => date('d M Y, h:i A'),
            'full_name'        => $fullName,
            'father_name'      => $fatherName,
            'mother_name'      => $motherName,
            'dob'              => $formattedDob,
            'gender'           => $gender,
            'marital_status'   => $maritalStatus,
            'place_of_birth'   => $placeOfBirth,
            'country'          => $country,
            'district'         => $district,
            'qualification'    => $qualification,
            'place_of_birth_region' => $placeOfBirthRegion,
            'email'            => $email,
            'mobile'           => $mobile,
            'address'          => $address,
            'permanent_address'=> $permanentAddress,
            'pin_code'         => $pinCode,
            'city'             => $city,
            'state'            => $state,
            'application_type' => $applicationType,
            'passport_type'    => $passportType,
            'passport_service_type' => $passportServiceType,
            'employment_type'  => $employmentType,
            'reason_for_applying' => $reasonForApplying,
            'documents'        => $documents,
            'additional_services' => $additionalServices,
            'declaration'      => $declaration,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= !empty($application) ? 'Application Summary - ' . e($application['reference_no']) : 'Application Status' ?> | Passport Seva Demo
    </title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="demo-banner no-print">
        <div class="container">
            Educational Demonstration Only — This is a college web development project, not an official government portal.
        </div>
    </div>

    <header class="site-header no-print">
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
                <a href="application.php" class="nav-link nav-cta">New Application</a>
            </nav>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            <?php if (!$isPost): ?>
                <div class="status-card">
                    <h1>No Application Submitted</h1>
                    <p>Please fill out the online passport application form first to view and print your application summary.</p>
                    <a href="application.php" class="btn btn-primary btn-lg">Go to Application Form</a>
                </div>

            <?php elseif (!empty($errors)): ?>
                <div class="status-card status-card-error" role="alert">
                    <h1>Submission Could Not Be Processed</h1>
                    <p>The following validation errors were detected on the server:</p>
                    <ul class="server-error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="status-actions">
                        <a href="application.php" class="btn btn-primary">Return to Application Form</a>
                    </div>
                </div>

            <?php else: ?>
                <div class="success-banner no-print" role="status">
                    <div>
                        <h1>Application Submitted Successfully</h1>
                        <p>Your passport application details have been recorded for review.</p>
                    </div>
                    <button type="button" class="btn btn-primary" id="print-btn">
                        Print Application
                    </button>
                </div>

                <article class="summary-sheet" aria-label="Passport Application Summary">
                    <div class="summary-header">
                        <div>
                            <span class="summary-kicker">Educational Demonstration • Confirmation Receipt</span>
                            <h2>Passport Application Summary</h2>
                        </div>
                        <div class="ref-box">
                            <span>Reference Number</span>
                            <strong><?= e($application['reference_no']) ?></strong>
                        </div>
                    </div>

                    <div class="summary-body">
                        <section class="summary-section">
                            <h3>Personal Details</h3>
                            <table class="summary-table">
                                <tbody>
                                    <tr>
                                        <th>Full Name</th>
                                        <td><?= e($application['full_name']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth</th>
                                        <td><?= e($application['dob']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <td><?= e($application['gender']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Marital Status</th>
                                        <td><?= e($application['marital_status']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Father's Name</th>
                                        <td><?= e($application['father_name']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Mother's Name</th>
                                        <td><?= e($application['mother_name']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Place of Birth</th>
                                        <td><?= e($application['place_of_birth']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Place of Birth Region</th>
                                        <td><?= e($application['place_of_birth_region']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </section>

                        <section class="summary-section">
                            <h3>Location, Education &amp; Contact</h3>
                            <table class="summary-table">
                                <tbody>
                                    <tr>
                                        <th>Country</th>
                                        <td><?= e($application['country']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td><?= e($application['state']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>District</th>
                                        <td><?= e($application['district']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Educational Qualification</th>
                                        <td><?= e($application['qualification']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email Address</th>
                                        <td><?= e($application['email']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Mobile Number</th>
                                        <td><?= e($application['mobile']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Residential Address</th>
                                        <td><?= nl2br(e($application['address'])) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Permanent Address</th>
                                        <td><?= nl2br(e($application['permanent_address'])) ?></td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td><?= e($application['city']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Residential PIN Code</th>
                                        <td><?= e($application['pin_code']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </section>

                        <section class="summary-section">
                            <h3>Passport Service Details</h3>
                            <table class="summary-table">
                                <tbody>
                                    <tr>
                                        <th>Application Type</th>
                                        <td><?= e($application['application_type']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Passport Type</th>
                                        <td><?= e($application['passport_type']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Passport Service Type</th>
                                        <td><?= e($application['passport_service_type']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Employment Type</th>
                                        <td><?= e($application['employment_type']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Reason for Applying</th>
                                        <td><?= nl2br(e($application['reason_for_applying'])) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Documents Submitted</th>
                                        <td><?= !empty($application['documents']) ? e(implode(', ', $application['documents'])) : 'None selected' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Additional Services</th>
                                        <td><?= !empty($application['additional_services']) ? e(implode(', ', $application['additional_services'])) : 'None selected' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Submission Date &amp; Time</th>
                                        <td><?= e($application['submitted_at']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </section>

                        <div class="summary-disclaimer">
                            <strong>Note:</strong> This summary is generated by an educational demonstration web application and does not represent an official government passport filing.
                        </div>
                    </div>
                </article>

                <div class="summary-footer-actions no-print">
                    <a href="index.php" class="btn btn-secondary">Back to Home</a>
                    <div class="right-actions">
                        <a href="application.php" class="btn btn-outline">Submit Another Application</a>
                        <button type="button" class="btn btn-primary btn-lg" id="print-btn-bottom">
                            Print Application
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer no-print">
        <div class="container footer-inner">
            <p><strong>Online Passport Application Registration</strong> — Educational Demonstration Project</p>
            <p>&copy; <?= date('Y') ?> College Programming Assignment 2</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
