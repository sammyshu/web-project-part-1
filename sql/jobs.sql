CREATE DATABASE IF NOT EXISTS matchfit;
USE matchfit;

DROP TABLE IF EXISTS jobs;

CREATE TABLE jobs (
    job_reference VARCHAR(5) PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    salary VARCHAR(100) NOT NULL,
    reports_to VARCHAR(100) NOT NULL,
    key_responsibilities TEXT NOT NULL,
    essential_requirements TEXT NOT NULL,
    preferable_requirements TEXT NOT NULL,
    closing_date DATE NOT NULL
);

INSERT INTO jobs VALUES (
    'FE204',
    'Front-End Developer, Member Portal',
    'Build and look after the pages our members use to join a club, book sessions and check their training progress.',
    '$78,000 to $90,000 a year plus super',
    'Digital Product Manager',
    'Build responsive pages with HTML5 and CSS3.\nTurn designs from the UX team into working pages.\nCheck pages work with screen readers and keyboards.\nFix bugs reported by clubs and members.\nKeep code tidy and commented for the rest of the team.',
    'Diploma or degree in IT, or equal experience.\nSolid knowledge of HTML5 and CSS3.\nUnderstanding of web accessibility (WCAG).\nComfortable using Git and GitHub.',
    'Experience with Jira or a similar tool.\nInterest in sport or fitness.\nBasic knowledge of web security.',
    '2026-11-30'
);

INSERT INTO jobs VALUES (
    'UX318',
    'UX/UI Designer, Event Registration',
    'Design clear, simple screens that let people sign up for club events in a few taps, on any device.',
    '$72,000 to $85,000 a year plus super',
    'Head of Design',
    'Sketch and prototype event sign-up flows.\nRun short usability tests with coaches and members.\nCreate colour palettes and layouts that pass contrast checks.\nWork closely with front-end developers.',
    'Portfolio showing web or app design work.\nExperience with a design tool such as Figma.\nGood understanding of accessible design.\nClear written and spoken communication.',
    'Basic HTML and CSS skills.\nExperience designing mobile first.\nVolunteer or playing experience in community sport.',
    '2026-11-30'
);