# UniConnect – University Student Portal

A teaching/demo Software Re-Engineering project built with HTML, CSS, JavaScript, PHP and MySQL.

## Requirements
- Windows, macOS or Linux
- XAMPP with Apache, PHP 8+ and MySQL/MariaDB
- VS Code or another code editor
- Modern browser

## Installation (XAMPP on Windows)
1. Extract the `UniConnect` folder.
2. Copy it into `C:\xampp\htdocs\`.
3. Open the XAMPP Control Panel.
4. Start **Apache** and **MySQL**.
5. Open `http://localhost/phpmyadmin`.
6. Select **Import**, choose `C:\xampp\htdocs\UniConnect\database.sql`, and run the import.
7. Open `C:\xampp\htdocs\UniConnect\config\database.php`. The default XAMPP settings are host `localhost`, database `uniconnect`, username `root`, and blank password. If your MySQL root account has a password, enter it here.
8. Visit `http://localhost/UniConnect/setup.php`. It creates demo accounts and sample academic data; rerunning it does not duplicate the seeded records.
9. Delete `setup.php` after successful setup.
10. Open `http://localhost/UniConnect/login.php`.

## Demo logins
| Role | Email | Password |
|---|---|---|
| Admin | admin@uniconnect.test | admin12345 |
| Faculty | faculty@uniconnect.test | faculty12345 |
| Faculty | faculty1@uniconnect.test | faculty12345 |
| Faculty | faculty2@uniconnect.test | faculty12345 |
| Student | student@uniconnect.test | student12345 |
| Student | student1@uniconnect.test | student12345 |
| Student | student2@uniconnect.test | student12345 |
| Student | student3@uniconnect.test | student12345 |
| Student | student4@uniconnect.test | student12345 |

On the login page, select a role to fill in its primary demo email and password, then click **Sign in**. All sample faculty accounts use `faculty12345`; all sample student accounts use `student12345`.
Change demo passwords and never deploy these credentials publicly.

Use the **Dark theme** button in the top bar to switch themes; your choice is saved in the browser.

## Role features
- Student: a self-service landing page for attendance, course catalog and registration, course history, class schedule, academic results, and announcements.
- Faculty: dashboard, assigned courses, attendance marking, result publishing.
- Admin: dashboard, create student/faculty accounts, add courses, publish announcements.

## Four-member project division

| Member | Responsibility | Main files |
|---|---|---|
| 1 | Authentication and shared interface | `login.php`, `logout.php`, `includes/header.php`, `includes/footer.php`, `dashboard.php`, `assets/css/style.css`, `assets/js/app.js` |
| 2 | Database and security | `database.sql`, `setup.php`, `config/database.php`, `includes/functions.php` |
| 3 | Student self-service features | `courses.php`, `course_history.php`, `attendance.php`, `timetable.php`, `results.php` |
| 4 | Faculty, admin, and announcements | `faculty/*.php`, `admin/*.php`, `announcements.php` |

For the class presentation, each member should explain and demonstrate their assigned
section. The existing `PRESENTATION_GUIDE.txt` includes the full speaking order,
demo steps, transition lines, and likely questions.

The student landing page is based on the academic services visible in the original
CMS screenshot. It links only to workflows implemented by this project; finance,
research requests, advising, surveys, and other services without supporting data
or workflows are intentionally not presented as available features.

## Suggested testing sequence
1. Sign in as admin; create another student and faculty account.
2. Add a course and assign it to the demo faculty.
3. Sign in as student; register for an available course.
4. Sign in as faculty; mark attendance and publish a result for an enrolled student.
5. Sign in as student; verify attendance and results.
6. Publish an announcement as admin; view it from all roles.

## Important notes and current project boundaries
- This is a functional academic prototype, not a production-ready university ERP.
- Student self-registration, password reset, file uploads, email notifications, timetable CRUD, semester promotion, GPA calculation, and course capacity/prerequisite rules are not included in this initial build.
- The admin user-management screen creates student and faculty accounts; it does not yet edit or deactivate them.
- Course registration currently allows registration in any active course. Add semester, capacity, prerequisites and registration-window rules if your instructor requires them.
- Faculty attendance/results are limited to courses assigned to the signed-in faculty account.
- Use prepared statements, password hashing, session regeneration, role checks, output escaping and CSRF tokens in form submissions.
- Before any public deployment, use HTTPS, non-default database credentials, secure cookie settings, stronger audit logging, backups and a security review.

## Software Re-Engineering report suggestion
Do not claim that an existing portal has defects unless you have inspected and documented them. Capture screenshots and workflows of your selected original portal, identify observed issues, then map each issue to a proposed improvement in UniConnect. Include requirements, use-case diagram, ERD, architecture, test cases and before/after screenshots.
# Uniconnect
