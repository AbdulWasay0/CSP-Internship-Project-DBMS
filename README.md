# CSP & Internship Management System

A university portal for managing Community Service Projects (CSPs) and internships. Students browse opportunities and apply, employees publish openings and review applications, and administrators manage accounts.

[Application files](Main%20Project/) · [Database diagram](CrowFootERD.drawio) · [SQL examples](Pics/) · [Final report](SE%20Final%20Project%20Report.pdf)

## Explore the portal

Start at [Choose.html](Main%20Project/Choose.html) to select a role. The interface uses HTML, CSS and JavaScript. PHP scripts read and write MySQL records through MySQLi.

| Role | What you can explore | Dashboard |
| --- | --- | --- |
| Student | Enter academic details, browse internships and apply for CSP activities | [Student dashboard](Main%20Project/Student-Dashboard.html) |
| Employee | Publish or edit opportunities, inspect applicant details and update application status | [Employee dashboard](Main%20Project/Employee-Dashboard.html) |
| Administrator | View record counts and add, edit or delete student and employee accounts | [Admin dashboard](Main%20Project/Admin-Dashboard.html) |

## Follow an internship application

1. An employee posts a title, company, date and description through [upload_internship.php](Main%20Project/upload_internship.php).
2. The [student listings page](Main%20Project/Student-Internship.html) requests the openings from [show_internship.php](Main%20Project/show_internship.php). **Apply Now** opens the student profile form.
3. [Apply_internship.php](Main%20Project/Apply_internship.php) saves the applicant's name, semester, CGPA and department in `internship_applications`.
4. The employee dashboard reads the applicant list through [get_applicants.php](Main%20Project/get_applicants.php). The [status handler](Main%20Project/update_status.php) accepts `Pending`, `Accepted` and `Rejected`.

The application insert currently saves the student's details without an internship ID. Keep this in mind when testing multiple openings.

## Preview locally

With PHP on your PATH, run these commands from a terminal.

```sh
git clone https://github.com/AbdulWasay0/CSP-Internship-Project-DBMS.git
cd CSP-Internship-Project-DBMS
php -S 127.0.0.1:8000 -t "Main Project"
```

Open [the role selector](http://127.0.0.1:8000/Choose.html). You can preview the entry screens before setting up the database. Sign-in, dashboard counts and form submissions require a working database.

### Connect MySQL

The repository includes database design materials and SQL screenshots. **There is no ready-to-import MySQL dump.** To run the data-backed workflows, enable PHP's `mysqli` extension and prepare a local schema using the queries in [Main Project](Main%20Project/).

1. Create a database named `csp_and_internship`. Use a local database account and sample records for testing.
2. Match the tables and columns to the PHP queries. The [SQL screenshots](Pics/Script%20SS%201.png) use Oracle-style types such as `VARCHAR2`, so adapt those examples for MySQL.
3. Check [connect.php](Main%20Project/connect.php) and the scripts that open their own `new mysqli` connections. Keep the local connection settings consistent across these files.
4. Open [the internship listing endpoint](http://127.0.0.1:8000/show_internship.php). A working connection and an empty `internships` table should return `[]`.

| Data | Table names used in the PHP files |
| --- | --- |
| Accounts and profiles | `students_registration_login`, `student_profile`, `faculty_profile`, `admin_credentials` |
| Internships | `internships`, `internship_applications` |
| Community service | `csp_activities`, `csp_applicantions` |

**Compatibility notes.** Some queries use `student_registration_login` or `csp_applicants` instead of the names above. Check those references against your schema. On case-sensitive systems, the request for `apply_csp.php` in [Student-Activity.html](Main%20Project/Student-Activity.html) also needs to match [Apply_csp.php](Main%20Project/Apply_csp.php).

## Project materials

- **Database reports** — [Part 1](CSP-Internship%20Project%20Report%201.pdf), [Part 2](CSP-Internship%20Project%20Report%202.pdf) and [Part 3](CSP-Internship%20Project%20Report%203.pdf)
- **Design and queries** — [Crow's foot diagram](CrowFootERD.drawio), [join example](Pics/Login%20Join.png) and [update example](Pics/Updation.png)
- **Earlier interface versions** — [Project Front End](Project%20Front%20End/)
- **Archived project files** — [Project DBMS.zip](Project%20DBMS.zip)
