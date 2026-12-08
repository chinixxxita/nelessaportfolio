NELESSA P. MORILLO - DYNAMIC PORTFOLIO WEBSITE
ITEC 311 - Web Systems & Technologies 2

PROJECT FEATURES
- Public-facing responsive portfolio website
- PHP and MySQL database connection
- Admin login with hashed password verification
- PHP session-based access control and logout
- CRUD modules for Skills, Projects, and Experience
- Personal Info update form
- Prepared statements for database insert, update, and delete operations
- Responsive pastel mint, cream, and pink design inspired by the supplied reference

REQUIREMENTS
- XAMPP (Apache and MySQL)
- PHP 8 or later recommended
- MySQL / phpMyAdmin

INSTALLATION
1. Extract the project folder into: C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Import database.sql.
5. If your MySQL username/password differs from the XAMPP default, edit config.php.
6. Open the website: http://localhost/Nelessa_Dynamic_Portfolio/
7. Open the admin page: http://localhost/Nelessa_Dynamic_Portfolio/admin/login.php


IMPORTANT SECURITY NOTE
The included login is a demo account for local class testing. Change the demo password before deployment. Do not publish this demo password on a live website.

CUSTOMIZATION
- Update Personal Info from the Admin Dashboard.
- Add/edit/delete skills, projects, and experience through the dashboard.
- The public profile photo is stored in assets/images/nelessa-profile.webp and is served as a bundled static asset. Replace this file to update the photo; commit and push the change so Render includes it on every deploy.
- Update the email address and other sample profile information before submission.

SUBMISSION
Compress the entire project folder, including database.sql and this README.txt, into:
FinalProject_Section&Morillo.zip
