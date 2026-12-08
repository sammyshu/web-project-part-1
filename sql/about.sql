CREATE DATABASE IF NOT EXISTS matchfit;
USE matchfit;


DROP TABLE IF EXISTS contributions;

CREATE TABLE contributions (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    role VARCHAR(50) NOT NULL,
    contributions_part1 TEXT NOT NULL,
    contributions_part2 TEXT NOT NULL,
    quote_ar VARCHAR(255) NOT NULL,
    quote_en VARCHAR(255) NOT NULL
);

INSERT INTO contributions
    (name, student_id, role, contributions_part1, contributions_part2, quote_ar, quote_en)
VALUES
(
    'Mayassa Baloch',
    '106242824',
    'Apply page and EOI submission',
    'Built and styled the Apply page (apply.html), focusing on form layout, accessibility, and responsive design.',
    'Built apply.php and process_eoi.php, sql/apply.sql to take the form, and validate and insert into sql/apply.sql.',
    'العمل الجماعي هو مفتاح النجاح',
    'Teamwork is the key to success'
),
(
    'Sammy',
    '106687632',
    'Home page, includes, login and manage area',
    'Designed and built the Home page (index.html), set the page design used across the site, and kept the Jira project up to date.',
    'Built includes, project skeleton/sqlfiles, settings.php, login.php, logout.php, sql/users.sql, and manage.php for authentication and managing EOIs.',
    'اليد الواحدة لا تصفق',
    'One hand doesn''t clap'
),
(
    'Ziad',
    '106218139',
    'About page',
    '',
    '',
    'التكنولوجيا تربطنا جميعاً',
    'Technology connects us all'
),
(
    'Adam',
    '106197830',
    'Jobs page and search',
    'Built the Jobs page (jobs.html), structuring the two vacancies and keeping the layout readable.',
    'Built jobs.php, search.php, and sql/jobs.sql to select jobs and filter them.',
    'البرمجة تبني المستقبل',
    'Programming builds the future'
);
