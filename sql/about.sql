CREATE DATABASE IF NOT EXISTS matchfit;
USE matchfit;

DROP TABLE IF EXISTS member_quotes;
DROP TABLE IF EXISTS contributions;
DROP TABLE IF EXISTS members;

CREATE TABLE members (
    student_id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

CREATE TABLE contributions (
    contribution_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    role VARCHAR(50) NOT NULL,
    contributions_part1 TEXT NOT NULL,
    contributions_part2 TEXT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES members(student_id)
);

CREATE TABLE member_quotes (
    student_id VARCHAR(20) NOT NULL,
    lang_code VARCHAR(5) NOT NULL,
    quote_text VARCHAR(255) NOT NULL,
    PRIMARY KEY (student_id, lang_code),
    FOREIGN KEY (student_id) REFERENCES members(student_id) ON DELETE CASCADE
);

INSERT INTO members (student_id, name) VALUES
('106242824', 'Mayassa Baloch'),
('106687632', 'Sammy Alabsi'),
('106218139', 'Ziad Tarek'),
('106197830', 'Adam Sadfi');

INSERT INTO contributions
    (student_id, role, contributions_part1, contributions_part2)
VALUES
(
    '106242824',
    'Apply page and EOI submission',
    'Built and styled the Apply page (apply.html), focusing on form layout, accessibility, and responsive design.',
    'Built apply.php and process_eoi.php, sql/eoi.sql to take the form, and validate and insert into sql/eoi.sql.'
),
(
    '106687632',
    'Home page, includes, login and manage area',
    'Designed and built the Home page (index.html), set the page design used across the site, and kept the Jira project up to date.',
    'Built includes, project skeleton/sqlfiles, settings.php, login.php, logout.php, sql/users.sql, and manage.php for authentication and managing EOIs.'
),
(
    '106218139',
    'About page',
    'Was assigned to build the about page.',
    'Was assigned to build about.php and have it dynamically load from about.sql.'
),
(
    '106197830',
    'Jobs page and search',
    'Built the Jobs page (jobs.html), structuring the two vacancies and keeping the layout readable.',
    'Built jobs.php, search.php, and sql/jobs.sql to select jobs and filter them.'
);

INSERT INTO member_quotes (student_id, lang_code, quote_text) VALUES
('106242824', 'ar', 'العمل الجماعي هو مفتاح النجاح'),
('106242824', 'en', 'Teamwork is the key to success'),
('106687632', 'ar', 'اليد الواحدة لا تصفق'),
('106687632', 'en', 'One hand doesn''t clap'),
('106218139', 'ar', 'التكنولوجيا تربطنا جميعاً'),
('106218139', 'en', 'Technology connects us all'),
('106197830', 'ar', 'البرمجة تبني المستقبل'),
('106197830', 'en', 'Programming builds the future');
