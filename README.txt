srinivasa service spvt ltd — PHP Website
===========================================

Structure
---------
index.php            Home page
about.php            About page
company.php          Company profile, management, contact details and map
services.php         Services page
contact.php          Contact page (with working PHP form handling)
includes/config.php  Company details + services data + SVG icon helper
includes/header.php  <head>, topbar, logo, navigation (auto active link)
includes/preloader.php  Animated preloader markup
includes/footer.php  Footer, back-to-top button, script include
assets/css/style.css All styles (responsive: mobile / tablet / laptop / desktop)
assets/js/main.js    Preloader, mobile menu, scroll reveal, counters, accordion,
                     scroll progress bar, back-to-top, form validation, parallax

How to run
----------
1. Copy the folder into your web root (XAMPP: htdocs/, WAMP: www/) or upload
   to any PHP 7.4+ hosting.
2. Open http://localhost/servise_company/index.php
   Or run locally:  php -S localhost:8000   (inside the folder)

Customising
-----------
- Company name, phone, email, address, working hours: includes/config.php ($site).
- Services (title, description, bullet points, icon): includes/config.php ($services).
  Everything (home cards, services page, footer list, contact dropdown) updates automatically.
- Colours and fonts: the :root variables at the top of assets/css/style.css.

Contact form
------------
Submissions are validated server-side, appended to enquiries.log and emailed via
PHP mail() to the address in $site['email']. On hosting without mail() configured,
replace the mail() call in contact.php with SMTP (e.g. PHPMailer).
Make sure the folder is writable if you want enquiries.log to be created.
