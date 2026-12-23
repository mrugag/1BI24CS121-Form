<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Application &amp; Registration Portal</title>
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="portal-header">
        <div class="container header-inner">
            <div class="brand">
                <img src="assets/logo.svg" alt="Portal Emblem" class="brand-logo">
                <div>
                    <span class="brand-tag">Academic &amp; Student Services</span>
                    <h1 class="brand-title">Online Application &amp; Registration Portal</h1>
                </div>
            </div>
            <div class="header-meta">
                <span class="status-pill">Applications Open</span>
            </div>
        </div>
    </header>

    <main class="container main-content">
        <div class="form-card">
            <div class="form-card-header">
                <div>
                    <h2>Applicant Registration Form</h2>
                    <p class="subtitle">Please fill in your details accurately to complete your online registration.</p>
                </div>
                <p class="required-legend"><span class="req">*</span> Indicates required field</p>
            </div>

            <div id="form-alert" class="alert alert-error hidden" role="alert" aria-live="polite">
                <strong>Please correct the highlighted errors before submitting.</strong>
                <span id="form-alert-detail"></span>
            </div>

            <form id="registrationForm" action="process.php" method="POST" novalidate>
                <!-- Section 1: Personal Information -->
                <section class="form-section" aria-labelledby="section-personal">
                    <div class="section-header">
                        <span class="section-number">1</span>
                        <div>
                            <h3 id="section-personal">Personal Information</h3>
                            <p class="section-desc">Basic identity and contact details of the applicant.</p>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group col-span-2">
                            <label for="full_name">Full Name <span class="req">*</span></label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="e.g., Aarav Sharma"
                                maxlength="100"
                                autocomplete="name"
                                required
                            >
                            <small class="field-hint">Enter your full legal name as per academic records.</small>
                            <span class="error-message" id="error-full_name"></span>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="req">*</span></label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                required
                            >
                            <small class="field-hint">Applicant must be at least 14 years old.</small>
                            <span class="error-message" id="error-dob"></span>
                        </div>

                        <div class="form-group">
                            <label class="group-label">Gender <span class="req">*</span></label>
                            <div class="radio-group" id="gender-group">
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Male" required>
                                    <span>Male</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Female">
                                    <span>Female</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Other">
                                    <span>Other</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Prefer not to say">
                                    <span>Prefer not to say</span>
                                </label>
                            </div>
                            <span class="error-message" id="error-gender"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="e.g., aarav.sharma@example.com"
                                maxlength="120"
                                autocomplete="email"
                                required
                            >
                            <small class="field-hint">Confirmation details apply to this email.</small>
                            <span class="error-message" id="error-email"></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number <span class="req">*</span></label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="e.g., 9876543210"
                                maxlength="16"
                                autocomplete="tel"
                                required
                            >
                            <small class="field-hint">10-digit mobile number (optional country code).</small>
                            <span class="error-message" id="error-phone"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Address Information -->
                <section class="form-section" aria-labelledby="section-address">
                    <div class="section-header">
                        <span class="section-number">2</span>
                        <div>
                            <h3 id="section-address">Address Information</h3>
                            <p class="section-desc">Current residential or correspondence address.</p>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group col-span-2">
                            <label for="address">Street Address <span class="req">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="House / Flat No., Building, Street, Locality"
                                maxlength="300"
                                autocomplete="street-address"
                                required
                            ></textarea>
                            <span class="error-message" id="error-address"></span>
                        </div>

                        <div class="form-group">
                            <label for="city">City <span class="req">*</span></label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                placeholder="e.g., Bengaluru"
                                maxlength="100"
                                autocomplete="address-level2"
                                required
                            >
                            <span class="error-message" id="error-city"></span>
                        </div>

                        <div class="form-group">
                            <label for="state">State <span class="req">*</span></label>
                            <input
                                type="text"
                                id="state"
                                name="state"
                                placeholder="e.g., Karnataka"
                                maxlength="100"
                                autocomplete="address-level1"
                                required
                            >
                            <span class="error-message" id="error-state"></span>
                        </div>

                        <div class="form-group">
                            <label for="pin_code">PIN Code <span class="req">*</span></label>
                            <input
                                type="text"
                                id="pin_code"
                                name="pin_code"
                                placeholder="e.g., 560004"
                                maxlength="6"
                                inputmode="numeric"
                                autocomplete="postal-code"
                                required
                            >
                            <small class="field-hint">6-digit postal PIN code.</small>
                            <span class="error-message" id="error-pin_code"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Academic Information -->
                <section class="form-section" aria-labelledby="section-academic">
                    <div class="section-header">
                        <span class="section-number">3</span>
                        <div>
                            <h3 id="section-academic">Academic Information</h3>
                            <p class="section-desc">Details about your current institution and programme.</p>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group col-span-2">
                            <label for="institution">Institution / College Name <span class="req">*</span></label>
                            <input
                                type="text"
                                id="institution"
                                name="institution"
                                placeholder="e.g., Bangalore Institute of Technology"
                                maxlength="150"
                                required
                            >
                            <span class="error-message" id="error-institution"></span>
                        </div>

                        <div class="form-group">
                            <label for="course">Course / Programme <span class="req">*</span></label>
                            <select id="course" name="course" required>
                                <option value="">-- Select Course / Programme --</option>
                                <option value="B.E. / B.Tech">B.E. / B.Tech</option>
                                <option value="B.Sc">B.Sc</option>
                                <option value="B.Com">B.Com</option>
                                <option value="B.A.">B.A.</option>
                                <option value="BCA">BCA</option>
                                <option value="M.Tech / M.E.">M.Tech / M.E.</option>
                                <option value="MCA">MCA</option>
                                <option value="M.Sc">M.Sc</option>
                                <option value="MBA">MBA</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-message" id="error-course"></span>
                        </div>

                        <div class="form-group">
                            <label for="department">Department <span class="req">*</span></label>
                            <select id="department" name="department" required>
                                <option value="">-- Select Department --</option>
                                <option value="Computer Science & Engineering">Computer Science &amp; Engineering</option>
                                <option value="Information Science & Engineering">Information Science &amp; Engineering</option>
                                <option value="Artificial Intelligence & ML">Artificial Intelligence &amp; ML</option>
                                <option value="Data Science">Data Science</option>
                                <option value="Electronics & Communication">Electronics &amp; Communication</option>
                                <option value="Electrical & Electronics">Electrical &amp; Electronics</option>
                                <option value="Mechanical Engineering">Mechanical Engineering</option>
                                <option value="Civil Engineering">Civil Engineering</option>
                                <option value="Commerce & Management">Commerce &amp; Management</option>
                                <option value="Basic Sciences & Humanities">Basic Sciences &amp; Humanities</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-message" id="error-department"></span>
                        </div>

                        <div class="form-group">
                            <label for="year_semester">Current Year / Semester <span class="req">*</span></label>
                            <select id="year_semester" name="year_semester" required>
                                <option value="">-- Select Year / Semester --</option>
                                <option value="1st Year (Sem 1 / 2)">1st Year (Sem 1 / 2)</option>
                                <option value="2nd Year (Sem 3 / 4)">2nd Year (Sem 3 / 4)</option>
                                <option value="3rd Year (Sem 5 / 6)">3rd Year (Sem 5 / 6)</option>
                                <option value="4th Year (Sem 7 / 8)">4th Year (Sem 7 / 8)</option>
                                <option value="Postgraduate / Final Year">Postgraduate / Final Year</option>
                                <option value="Graduate / Alumni">Graduate / Alumni</option>
                            </select>
                            <span class="error-message" id="error-year_semester"></span>
                        </div>

                        <div class="form-group">
                            <label for="previous_qualification">Previous Qualification <span class="optional-tag">(Optional)</span></label>
                            <input
                                type="text"
                                id="previous_qualification"
                                name="previous_qualification"
                                placeholder="e.g., 12th / PUC / Diploma in CSE"
                                maxlength="150"
                            >
                            <small class="field-hint">Mention your last completed degree or board exam.</small>
                            <span class="error-message" id="error-previous_qualification"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Application Information -->
                <section class="form-section" aria-labelledby="section-application">
                    <div class="section-header">
                        <span class="section-number">4</span>
                        <div>
                            <h3 id="section-application">Application Information</h3>
                            <p class="section-desc">Specify the purpose of your registration and any remarks.</p>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group col-span-2">
                            <label for="purpose">Purpose of Application <span class="req">*</span></label>
                            <select id="purpose" name="purpose" required>
                                <option value="">-- Select Purpose --</option>
                                <option value="Course / Programme Enrollment">Course / Programme Enrollment</option>
                                <option value="Workshop / Seminar Registration">Workshop / Seminar Registration</option>
                                <option value="Hackathon / Technical Event">Hackathon / Technical Event</option>
                                <option value="Internship Programme">Internship Programme</option>
                                <option value="Industrial Visit">Industrial Visit</option>
                                <option value="Scholarship / Financial Aid">Scholarship / Financial Aid</option>
                                <option value="General Student Registration">General Student Registration</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-message" id="error-purpose"></span>
                        </div>

                        <div class="form-group col-span-2">
                            <label for="remarks">Additional Information / Remarks <span class="optional-tag">(Optional)</span></label>
                            <textarea
                                id="remarks"
                                name="remarks"
                                rows="4"
                                placeholder="Share any relevant notes, special requirements, or questions..."
                                maxlength="1000"
                            ></textarea>
                            <small class="field-hint">Maximum 1000 characters.</small>
                            <span class="error-message" id="error-remarks"></span>
                        </div>
                    </div>
                </section>

                <div class="form-actions">
                    <button type="reset" id="resetBtn" class="btn btn-secondary">Reset Form</button>
                    <button type="submit" id="submitBtn" class="btn btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </main>

    <footer class="portal-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Online Application &amp; Registration Portal. Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
