# Online Application & Registration Portal

A complete, responsive online application and registration web application built with **HTML5**, **CSS3**, **JavaScript**, **jQuery**, and **PHP 8.4**—without any frontend or backend frameworks, build tools, or database dependencies.

## Features

- **4-Section Registration Form**: Personal Information, Address Information, Academic Information, and Application Information.
- **Client-Side Validation (JavaScript + jQuery)**:
  - Required-field checks, email format, phone number (10–15 digits), 6-digit PIN code, and date of birth validation (no future dates, age 14–100).
  - Inline error messages near each field, real-time feedback on edit, and automatic scroll to the first invalid field.
  - Clean reset behavior clearing all validation states.
- **Server-Side Processing & Security (PHP 8.4)**:
  - Strict `POST` handling with graceful error page for direct `GET` access to `process.php`.
  - Full server-side re-validation and trimming of all inputs.
  - Output escaping via `htmlspecialchars()` to prevent XSS / HTML injection.
  - PHP warnings and stack traces hidden from end users.
- **Printable Confirmation Receipt**:
  - Dynamically populated registration receipt with a generated Reference ID and timestamp.
  - Dedicated `@media print` stylesheet that hides navigation and action buttons for clean paper/PDF printing via `window.print()`.

---

## Project Structure

```text
1BI24CS121-Form/
├── Dockerfile         # PHP 8.4 Apache container configuration for Render
├── .dockerignore      # Excludes .git and dev files from the Docker build context
├── index.php          # Main entry point with the 4-section registration form
├── process.php        # Server-side validation, sanitization, and confirmation receipt
├── css/
│   └── style.css      # Modern responsive layout, validation states, and @media print rules
├── js/
│   └── script.js      # jQuery & JavaScript client-side validation and UX helpers
├── assets/
│   └── logo.svg       # Vector emblem used in the portal header and favicon
└── README.md          # Documentation, testing guide, and deployment instructions
```

---

## Running Locally

### Option 1: PHP Built-in Server
1. Open a terminal in the repository root (`1BI24CS121-Form`):
   ```bash
   php -S localhost:8000
   ```
2. Open your browser and visit `http://localhost:8000`.

### Option 2: Docker (Matches Render Environment)
1. Build the Docker image from the repository root:
   ```bash
   docker build -t online-registration .
   ```
2. Run the container (defaults to port `10000`, or pass `-e PORT=8080 -p 8080:8080`):
   ```bash
   docker run --rm -p 10000:10000 online-registration
   ```
3. Open your browser and visit `http://localhost:10000`.

---

## Testing Checklist

1. **Normal Successful Submission**: Fill all required fields with valid data and click **Submit Application**. Verify `process.php` displays the confirmation receipt with your submitted details and a generated Reference ID.
2. **Empty Required Fields**: Click **Submit Application** on an empty form. Verify inline errors appear under each required field and submission is blocked.
3. **Invalid Email**: Enter `invalid-email` in Email Address. Verify client-side error appears; also test server-side rejection by temporarily bypassing client validation (e.g., via `curl -X POST`).
4. **Invalid Phone Number**: Enter `12345` or `abcdef`. Verify validation rejects it on both client and server.
5. **Invalid PIN Code**: Enter `1234` or `56000A`. Verify validation requires exactly 6 digits.
6. **Special Characters / XSS Test**: Submit `<script>alert('xss')</script>` or `O'Connor & Sons` in Full Name or Remarks. Verify `process.php` renders the literal characters safely without executing scripts.
7. **Print Functionality**: On the confirmation receipt page, click **Print Receipt** (`window.print()`). Verify header, footer, and action buttons are hidden in print preview while all registration sections remain crisp and readable.
8. **Mobile Responsiveness**: Resize the browser below `768px` (or use DevTools device toolbar). Verify the 2-column grid collapses cleanly to a single column and buttons stack full-width.

---

## Deploying to Render

This repository is configured for **Render** using the included `Dockerfile` (`php:8.4-apache`) and `.dockerignore`.

### How the Docker Setup Works
- Uses the official `php:8.4-apache` image.
- Enables Apache `rewrite` and `headers` modules.
- Copies the application files from the repository root into `/var/www/html` with `index.php` as the default entry point.
- Binds Apache to `0.0.0.0` on the port provided by Render's `PORT` environment variable (defaulting to `10000`).

### Step-by-Step Render Deployment Instructions

1. **Push Your Repository to GitHub / GitLab**:
   - Commit `Dockerfile`, `.dockerignore`, `README.md`, and all application files (`index.php`, `process.php`, `css/`, `js/`, `assets/`) and push to your remote repository.
2. **Create a New Web Service on Render**:
   - Sign in at [render.com](https://render.com/) and click **New +** → **Web Service**.
   - Connect and select your `1BI24CS121-Form` repository.
3. **Configure Service Settings**:
   - **Runtime / Language**: Select **Docker** (Render will automatically detect the `Dockerfile` at the repository root).
   - **Region**: Choose the region closest to you.
   - **Branch**: Select your main branch (e.g., `main`).
   - **Root Directory**: Leave blank (repository root).
   - **Instance Type**: Select **Free** (or your preferred tier).
   - **Environment Variables**: No custom environment variables or database are required (`PORT` is automatically injected by Render).
4. **Deploy**:
   - Click **Create Web Service**. Render will build the Docker image and start Apache on the assigned `PORT`.
5. **Verify the Live Deployment**:
   - Once the build status shows **Live**, open the generated `https://<your-service>.onrender.com` URL.
   - Submit a test registration to verify `index.php`, client-side validation, `process.php` server-side validation, the confirmation receipt, and print functionality.

---

## Deploying to InfinityFree

This project is ready for standard PHP shared hosting (such as **InfinityFree**) with no modifications needed:
- Entry point is `index.php`.
- All asset paths (`css/style.css`, `js/script.js`, `assets/logo.svg`) are relative.
- No database, Composer, Node.js, or SSH access is required.
- Compatible with PHP 8.4.

### Step-by-Step Deployment Instructions

1. **Create an InfinityFree Account & Hosting Account**:
   - Sign in at [infinityfree.com](https://www.infinityfree.com/) and create a new hosting account with a free subdomain (or your custom domain).
2. **Verify PHP Version**:
   - In the InfinityFree Control Panel (vPanel), open **Select PHP Version** and ensure it is set to **PHP 8.2 / 8.3 / 8.4**.
3. **Open File Manager (or FTP)**:
   - From the InfinityFree Client Area, click **File Manager** (or connect via FileZilla using your FTP credentials).
   - Navigate into the `htdocs/` directory (this is the public web root).
   - Remove any default placeholder `index2.html` file if present.
4. **Upload Project Files**:
   - Upload the **contents** of `OnlineRegistration/` directly into `htdocs/` so that `htdocs/index.php` is at the root:
     - `htdocs/index.php`
     - `htdocs/process.php`
     - `htdocs/css/style.css`
     - `htdocs/js/script.js`
     - `htdocs/assets/logo.svg`
5. **Test the Live Site**:
   - Open your InfinityFree domain URL (e.g., `http://your-site.infinityfreeapp.com/`) in a browser.
   - Submit a test registration and verify the confirmation receipt and print preview work as expected.
