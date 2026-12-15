# Online Passport Application Registration (Demo)

A simple, responsive **Online Passport Application Registration** web application built for a college Web Technologies assignment using **HTML5**, **CSS3**, **Vanilla JavaScript**, **jQuery**, and **PHP**.

> **Disclaimer:** This is an educational demonstration project and is **not** an official government portal. No database, login, payment processing, or external APIs are used.

---

## Features & Technologies

- **HTML5**: Semantic structure across `index.php`, `application.php`, and `success.php`.
- **CSS3**: Navy blue and white theme with responsive Grid/Flexbox layouts and `@media print` rules for hard-copy printing.
- **Vanilla JavaScript**: `PassportValidator` client-side validation for required fields, date of birth, email format, and 10–15 digit mobile numbers.
- Expanded applicant form: parent names, marital status, location and education dropdowns, present and permanent addresses, PIN code, employment and passport service options, document selections, additional services, and a required declaration.
- **jQuery**: Mobile navigation toggle, form completion progress bar, live age calculation, address character counter, contextual service notes, and form reset/print handlers.
- **PHP 8.2**: Processes form submissions via `POST` in `success.php`, validates inputs server-side, generates a reference number (`PSP-YYYY-XXXXXX`), and escapes all output with `htmlspecialchars()` to prevent HTML injection.

---

## Folder Structure

```text
passport-application/
├── index.php        # Homepage with introduction and Apply Now button
├── application.php  # Passport application form (POST to success.php)
├── success.php      # Server validation + formatted printable summary
├── css/
│   └── style.css    # Navy blue & white responsive and print styles
├── js/
│   └── script.js    # Vanilla JS validation and jQuery interactivity
├── Dockerfile       # Apache + PHP 8.2 container configuration
└── README.md        # Local Docker & Render deployment instructions
```

---

## Running Locally Using Docker

1. Open a terminal inside the `passport-application` directory:
   ```bash
   cd passport-application
   ```
2. Build the Docker image:
   ```bash
   docker build -t passport-application .
   ```
3. Run the container locally on port `8080`:
   ```bash
   docker run --rm -p 8080:80 passport-application
   ```
4. Open your browser and visit:
   ```
   http://localhost:8080/
   ```

---

## Deploying to Cloud Hosting Using Render

Render supports Docker-based PHP web services directly from a GitHub repository.

1. **Push Project to GitHub**:
   - Create a new GitHub repository and push the `passport-application` folder (ensure `Dockerfile` is at the root of the repository, or configure Render's **Root Directory** to `passport-application`).
2. **Create a Render Web Service**:
   - Sign in at [render.com](https://render.com) and click **New +** &rarr; **Web Service**.
   - Connect your GitHub repository.
3. **Configure Service Settings**:
   - **Language / Environment**: `Docker`
   - **Root Directory**: `passport-application` *(if `passport-application` is a subfolder in your repo; leave blank if the repo root already contains `Dockerfile`)*
   - **Instance Type**: `Free`
4. **Deploy**:
   - Click **Create Web Service**.
   - Render builds the `php:8.2-apache` image using `Dockerfile`, binds Apache automatically to Render's `$PORT`, and gives you a live `https://<your-app>.onrender.com` URL.

---

## Testing Checklist

1. **Homepage**: Visit `/` (`index.php`) and click **Apply Now** to open `application.php`.
2. **Empty & Invalid Validation**:
   - Submit empty form to confirm inline errors and the error summary banner appear.
   - Enter an invalid email (`test@bad`) and short mobile number (`12345`) to confirm client-side validation blocks submission.
3. **Valid Submission**: Fill all 10 fields with valid data and click **Submit Application**.
4. **Summary & HTML Escaping**: Confirm `success.php` displays all submitted values cleanly with a generated `PSP-YYYY-XXXXXX` reference number and escapes special characters like `<script>`.
5. **Print Application**: Click **Print Application** on `success.php` and verify the print preview hides the navigation and action buttons.
