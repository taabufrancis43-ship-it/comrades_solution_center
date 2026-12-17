COMRADES SOLUTION CENTRE LIMITED — WEBSITE UI STARTER

CONTENTS
- PHP page files: index.php, services.php, marketplace.php, loans.php,
  login.php, register.php, dashboard.php
- includes/header.php and includes/footer.php
- assets/css/style.css
- assets/js/app.js

IMPORTANT
This is the first user-interface prototype only. The forms are demonstration
forms and do not create accounts, submit real loan applications, process
payments, save products, or connect to a database. Do not use it to collect
real customer information yet.

RUN LOCALLY WITH XAMPP
1. Install/start XAMPP.
2. Start Apache in the XAMPP Control Panel. MySQL is not needed for this UI-only stage.
3. Copy the whole "comrades_solution_centre" folder into:
   C:\\xampp\\htdocs\\
4. Open this address in your browser:
   http://localhost/comrades_solution_centre/
5. Open index.php, services.php, marketplace.php, loans.php, login.php,
   register.php and dashboard.php to explore the pages.

NEXT DEVELOPMENT STAGES
1. Confirm requirements and user roles.
2. Design the MySQL database.
3. Implement secure PHP authentication and role permissions.
4. Connect forms to backend validation and database operations.
5. Add product listings, order workflows, academic requests and loan workflows.
6. Add security, testing, backups and deployment.
7. Add PWA manifest, icons and service worker, then test installation over HTTPS.

Do not store passwords in plain text. Use PHP password_hash() and
password_verify() when authentication is implemented. Validate and authorize
all sensitive operations on the server, not only in JavaScript.
