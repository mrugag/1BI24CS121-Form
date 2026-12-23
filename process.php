<?php
declare(strict_types=1);

// Prevent PHP warnings or stack traces from being displayed to end users
ini_set('display_errors', '0');
error_reporting(E_ALL);

/**
 * Escape output safely for HTML context to prevent XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Safely read and trim a POST string field.
 */
function get_post_string(string $key): string
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }
    return trim($_POST[$key]);
}

/**
 * Measure string length safely with mbstring fallback.
 */
function str_len(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = [];
$data = [];

if ($isPost) {
    // Read and trim all submitted values
    $data = [
        'full_name'              => get_post_string('full_name'),
        'dob'                    => get_post_string('dob'),
        'gender'                 => get_post_string('gender'),
        'email'                  => get_post_string('email'),
        'phone'                  => get_post_string('phone'),
        'address'                => get_post_string('address'),
        'city'                   => get_post_string('city'),
        'state'                  => get_post_string('state'),
        'pin_code'               => get_post_string('pin_code'),
        'institution'            => get_post_string('institution'),
        'course'                 => get_post_string('course'),
        'department'             => get_post_string('department'),
        'year_semester'          => get_post_string('year_semester'),
        'previous_qualification' => get_post_string('previous_qualification'),
        'purpose'                => get_post_string('purpose'),
        'remarks'                => get_post_string('remarks'),
    ];

    // 1. Personal Information validation
    if ($data['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (str_len($data['full_name']) < 2 || str_len($data['full_name']) > 100) {
        $errors[] = 'Full Name must be between 2 and 100 characters.';
    }

    if ($data['dob'] === '') {
        $errors[] = 'Date of Birth is required.';
    } else {
        $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $data['dob']);
        $dobErrors = DateTimeImmutable::getLastErrors();
        $hasParseErrors = is_array($dobErrors) && ($dobErrors['warning_count'] > 0 || $dobErrors['error_count'] > 0);

        if ($dobObj === false || $hasParseErrors || $dobObj->format('Y-m-d') !== $data['dob']) {
            $errors[] = 'Date of Birth must be a valid date.';
        } else {
            $today = new DateTimeImmutable('today');
            if ($dobObj > $today) {
                $errors[] = 'Date of Birth cannot be in the future.';
            } else {
                $age = $dobObj->diff($today)->y;
                if ($age < 14 || $age > 100) {
                    $errors[] = 'Applicant age must be between 14 and 100 years.';
                }
            }
        }
    }

    $allowedGenders = ['Male', 'Female', 'Other', 'Prefer not to say'];
    if ($data['gender'] === '') {
        $errors[] = 'Gender is required.';
    } elseif (!in_array($data['gender'], $allowedGenders, true)) {
        $errors[] = 'Please select a valid Gender option.';
    }

    if ($data['email'] === '') {
        $errors[] = 'Email Address is required.';
    } elseif (str_len($data['email']) > 120 || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid Email Address.';
    }

    if ($data['phone'] === '') {
        $errors[] = 'Phone Number is required.';
    } else {
        $normalizedPhone = preg_replace('/[\s\-()]+/', '', $data['phone']) ?? '';
        if (!preg_match('/^\+?\d{10,15}$/', $normalizedPhone)) {
            $errors[] = 'Phone Number must contain 10 to 15 digits (optional leading +).';
        }
    }

    // 2. Address Information validation
    if ($data['address'] === '') {
        $errors[] = 'Street Address is required.';
    } elseif (str_len($data['address']) < 5 || str_len($data['address']) > 300) {
        $errors[] = 'Street Address must be between 5 and 300 characters.';
    }

    if ($data['city'] === '') {
        $errors[] = 'City is required.';
    } elseif (str_len($data['city']) < 2 || str_len($data['city']) > 100) {
        $errors[] = 'City must be between 2 and 100 characters.';
    }

    if ($data['state'] === '') {
        $errors[] = 'State is required.';
    } elseif (str_len($data['state']) < 2 || str_len($data['state']) > 100) {
        $errors[] = 'State must be between 2 and 100 characters.';
    }

    if ($data['pin_code'] === '') {
        $errors[] = 'PIN Code is required.';
    } elseif (!preg_match('/^\d{6}$/', $data['pin_code'])) {
        $errors[] = 'PIN Code must be a valid 6-digit number.';
    }

    // 3. Academic Information validation
    if ($data['institution'] === '') {
        $errors[] = 'Institution / College Name is required.';
    } elseif (str_len($data['institution']) < 2 || str_len($data['institution']) > 150) {
        $errors[] = 'Institution / College Name must be between 2 and 150 characters.';
    }

    if ($data['course'] === '') {
        $errors[] = 'Course / Programme is required.';
    } elseif (str_len($data['course']) > 100) {
        $errors[] = 'Course / Programme value is too long.';
    }

    if ($data['department'] === '') {
        $errors[] = 'Department is required.';
    } elseif (str_len($data['department']) > 100) {
        $errors[] = 'Department value is too long.';
    }

    if ($data['year_semester'] === '') {
        $errors[] = 'Current Year / Semester is required.';
    } elseif (str_len($data['year_semester']) > 100) {
        $errors[] = 'Current Year / Semester value is too long.';
    }

    if (str_len($data['previous_qualification']) > 150) {
        $errors[] = 'Previous Qualification must not exceed 150 characters.';
    }

    // 4. Application Information validation
    if ($data['purpose'] === '') {
        $errors[] = 'Purpose of Application is required.';
    } elseif (str_len($data['purpose']) > 120) {
        $errors[] = 'Purpose of Application value is too long.';
    }

    if (str_len($data['remarks']) > 1000) {
        $errors[] = 'Additional Information / Remarks must not exceed 1000 characters.';
    }

    if (!empty($errors)) {
        http_response_code(422);
    } else {
        $referenceId = 'REG-' . strtoupper(bin2hex(random_bytes(4)));
        $submittedAt = date('d M Y, h:i A');
        $dobFormatted = DateTimeImmutable::createFromFormat('Y-m-d', $data['dob'])?->format('d M Y') ?? $data['dob'];
    }
} else {
    http_response_code(405);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php
        if (!$isPost) {
            echo 'Invalid Access — Online Registration Portal';
        } elseif (!empty($errors)) {
            echo 'Submission Error — Online Registration Portal';
        } else {
            echo 'Registration Confirmation — Online Registration Portal';
        }
        ?>
    </title>
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="portal-header no-print">
        <div class="container header-inner">
            <div class="brand">
                <img src="assets/logo.svg" alt="Portal Emblem" class="brand-logo">
                <div>
                    <span class="brand-tag">Academic &amp; Student Services</span>
                    <h1 class="brand-title">Online Application &amp; Registration Portal</h1>
                </div>
            </div>
            <div class="header-meta">
                <a href="index.php" class="header-link">New Registration</a>
            </div>
        </div>
    </header>

    <main class="container main-content">
        <?php if (!$isPost): ?>
            <div class="status-card status-warning">
                <div class="status-icon" aria-hidden="true">!</div>
                <h2>No Form Submission Detected</h2>
                <p>This page processes registration forms submitted via POST. Please complete and submit the registration form first.</p>
                <div class="card-actions">
                    <a href="index.php" class="btn btn-primary">Go to Registration Form</a>
                </div>
            </div>

        <?php elseif (!empty($errors)): ?>
            <div class="status-card status-error">
                <div class="status-icon" aria-hidden="true">&times;</div>
                <h2>Submission Could Not Be Processed</h2>
                <p>The server detected the following validation issues with your submission:</p>
                <ul class="server-error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="card-actions">
                    <button type="button" class="btn btn-secondary" onclick="history.back()">Go Back &amp; Edit</button>
                    <a href="index.php" class="btn btn-primary">Return to Registration Form</a>
                </div>
            </div>

        <?php else: ?>
            <article class="receipt-card" aria-label="Registration Confirmation Receipt">
                <div class="receipt-banner">
                    <div class="receipt-success-badge" aria-hidden="true">&#10003;</div>
                    <div>
                        <span class="receipt-eyebrow">Official Registration Receipt</span>
                        <h2>Registration Successful!</h2>
                        <p class="receipt-message">
                            Thank you, <strong><?php echo e($data['full_name']); ?></strong>. Your application has been validated and recorded successfully.
                        </p>
                    </div>
                </div>

                <div class="receipt-meta-bar">
                    <div class="meta-item">
                        <span class="meta-label">Reference ID</span>
                        <span class="meta-value mono"><?php echo e($referenceId); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Submitted On</span>
                        <span class="meta-value"><?php echo e($submittedAt); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Status</span>
                        <span class="meta-badge">Confirmed</span>
                    </div>
                </div>

                <div class="receipt-body">
                    <!-- Section 1: Personal Information -->
                    <section class="receipt-section">
                        <h3>Personal Information</h3>
                        <dl class="detail-grid">
                            <div class="detail-item">
                                <dt>Full Name</dt>
                                <dd><?php echo e($data['full_name']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Date of Birth</dt>
                                <dd><?php echo e($dobFormatted); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Gender</dt>
                                <dd><?php echo e($data['gender']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Email Address</dt>
                                <dd><?php echo e($data['email']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Phone Number</dt>
                                <dd><?php echo e($data['phone']); ?></dd>
                            </div>
                        </dl>
                    </section>

                    <!-- Section 2: Address Information -->
                    <section class="receipt-section">
                        <h3>Address Information</h3>
                        <dl class="detail-grid">
                            <div class="detail-item col-span-2">
                                <dt>Street Address</dt>
                                <dd><?php echo nl2br(e($data['address'])); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>City</dt>
                                <dd><?php echo e($data['city']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>State</dt>
                                <dd><?php echo e($data['state']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>PIN Code</dt>
                                <dd><?php echo e($data['pin_code']); ?></dd>
                            </div>
                        </dl>
                    </section>

                    <!-- Section 3: Academic Information -->
                    <section class="receipt-section">
                        <h3>Academic Information</h3>
                        <dl class="detail-grid">
                            <div class="detail-item col-span-2">
                                <dt>Institution / College Name</dt>
                                <dd><?php echo e($data['institution']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Course / Programme</dt>
                                <dd><?php echo e($data['course']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Department</dt>
                                <dd><?php echo e($data['department']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Current Year / Semester</dt>
                                <dd><?php echo e($data['year_semester']); ?></dd>
                            </div>
                            <div class="detail-item">
                                <dt>Previous Qualification</dt>
                                <dd><?php echo $data['previous_qualification'] !== '' ? e($data['previous_qualification']) : '<span class="muted">Not provided</span>'; ?></dd>
                            </div>
                        </dl>
                    </section>

                    <!-- Section 4: Application Information -->
                    <section class="receipt-section">
                        <h3>Application Information</h3>
                        <dl class="detail-grid">
                            <div class="detail-item col-span-2">
                                <dt>Purpose of Application</dt>
                                <dd><?php echo e($data['purpose']); ?></dd>
                            </div>
                            <div class="detail-item col-span-2">
                                <dt>Additional Information / Remarks</dt>
                                <dd><?php echo $data['remarks'] !== '' ? nl2br(e($data['remarks'])) : '<span class="muted">None</span>'; ?></dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <div class="receipt-footer-note">
                    <p>Please print or save a copy of this confirmation receipt for your records.</p>
                </div>

                <div class="receipt-actions no-print">
                    <a href="index.php" class="btn btn-secondary">Back to Registration Form</a>
                    <button type="button" id="printReceiptBtn" class="btn btn-primary" onclick="window.print()">Print Receipt</button>
                </div>
            </article>
        <?php endif; ?>
    </main>

    <footer class="portal-footer no-print">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Online Application &amp; Registration Portal. Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP.</p>
        </div>
    </footer>
</body>
</html>
