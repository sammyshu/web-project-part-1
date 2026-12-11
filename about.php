<?php

require_once __DIR__ . '/settings.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($val)
{
    /*Just helps shorten output validation*/
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}

$members = array();
$db_error = '';

try {
    $conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);
    if (!$conn) {
        $db_error = 'Could not reach the database. Please check that MySQL/MariaDB is running.';
        $db_errors[] = "Database connection failed in " . __FILE__ . ": " . mysqli_connect_error();
    } else {
        $quotes_exists = mysqli_query($conn, "SHOW TABLES LIKE 'member_quotes'");
        $contributions_exists = mysqli_query($conn, "SHOW TABLES LIKE 'contributions'");
        $about_tables_missing = !$quotes_exists || mysqli_num_rows($quotes_exists) === 0 || !$contributions_exists || mysqli_num_rows($contributions_exists) === 0;
        if ($quotes_exists) {
            mysqli_free_result($quotes_exists);
        }
        if ($contributions_exists) {
            mysqli_free_result($contributions_exists);
        }
        if ($about_tables_missing) {
            execute_sql_file('/sql/about.sql', __FILE__);
        }
        $result = mysqli_query($conn, 'SELECT m.student_id, m.name, c.role,
                                              c.contributions_part1, c.contributions_part2
                                       FROM contributions c
                                       JOIN members m ON m.student_id = c.student_id
                                       ORDER BY c.contribution_id');
        if ($result === false) {
            $db_error = 'Could not read the contributions table. Try importing sql/about.sql.';
            $db_errors[] = mysqli_error($conn);
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                $members[] = $row;
            }
            mysqli_free_result($result);

            $quote_result = mysqli_query($conn, 'SELECT student_id, lang_code, quote_text FROM member_quotes');
            if ($quote_result) {
                while ($quote = mysqli_fetch_assoc($quote_result)) {
                    foreach ($members as $i => $member) {
                        if ($member['student_id'] === $quote['student_id']) {
                            $members[$i]['quotes'][$quote['lang_code']] = $quote['quote_text'];
                        }
                    }
                }
                mysqli_free_result($quote_result);
            }
        }
        mysqli_close($conn);
    }
} catch (mysqli_sql_exception $e) {
    $db_error = 'Mysqli exception occurred.';
    $db_errors[] = "Mysqli exception in " . __FILE__ . ": " .  $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Meet the team behind the MatchFit website"/>
    <meta name="author" content="Sammy Alabsi (106687632), Mayassa Baloch (106242824), Group 7"/>
    <link rel="stylesheet" href="styles/style.css">
    <title>About Us | MatchFit Sports</title>

    <!-- Page-specific styles -->
    <style>
        /* Styling the Student ID Badge */
        .student-id {
            background-color: var(--logo-blue);
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 10px;
        }

        /* Styling the Group Photo */
        .group-photo {
            text-align: center;
            margin: 3rem 0;
        }
        .group-photo img {
            border-radius: 16px;
            border: 4px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 100%;
            height: auto;
        }
        .group-photo figcaption {
            margin-top: 1rem;
            font-style: italic;
            color: #606060;
        }

    </style>
</head>
<body>

<?php require_once __DIR__ . '/header.inc'; ?>

    <main id="main-content">
        <div class="container">
            <h1 style="text-align: center; margin-top: 2rem;">About Our Team</h1>
            <p style="text-align: center; max-width: 800px; margin: 0 auto 3rem auto;">
                We are Group 7, the minds behind the MatchFit Sports website. We worked together to design, build, and test a complete web experience.
            </p>

            <section aria-labelledby="group-heading">
                <h2 id="group-heading">Group details</h2>
                <ul>
                    <li><strong>Group:</strong> G7
                        <ul>
                            <li><strong>Class day/time:</strong> Sundays and Tuesdays at 9:00 AM</li>
                            <li><strong>Unit:</strong> COS10026 Web Technology Project, Study Period 3 2026</li>
                        </ul>
                    </li>
                </ul>
            </section>

            <!-- Group Photo -->
            <figure class="group-photo">
                <!-- Group photo -->
                <img src="images/group_picture.jpeg" alt="A photo of Group 7 all together" width="500" height="360">
                <figcaption>Group 7 - The MatchFit Team</figcaption>
            </figure>

            <!-- Member Contributions and Quotes (All Arabic) -->
            <section aria-labelledby="members-heading">
                <h2 id="members-heading">Contributions</h2>
                <?php if ($db_error !== ''): ?>
                    <p class="error" role="alert"><?= h($db_error) ?></p>
                <?php elseif (empty($members)): ?>
                    <p>No member contributions have been recorded yet.</p>
                <?php else: ?>
                    <dl>
                        <?php foreach ($members as $member): ?>
                            <dt><?= h($member['name']) ?> <span class="student-id">ID: <?= h($member['student_id']) ?></span></dt>
                            <dd><?= h($member['role']) ?></dd>
                            <dd><strong>Part 1:</strong> <?= h($member['contributions_part1']) ?></dd>
                            <dd><strong>Part 2:</strong> <?= h($member['contributions_part2']) ?></dd>
                            <dd>
                                <blockquote>
                                    <p lang="ar" dir="rtl"><?= h(isset($member['quotes']['ar']) ? $member['quotes']['ar'] : '') ?></p>
                                    <p>"<?= h(isset($member['quotes']['en']) ? $member['quotes']['en'] : '') ?>" (English Translation)</p>
                                </blockquote>
                            </dd>
                        <?php endforeach; ?>
                    </dl>
                <?php endif; ?>
            </section>
            <section aria-labelledby="table-heading"> 
                <h2 id="table-heading">Fun Facts</h2>
                <div class="table-scroll">
                <table class="data-table">
                    <caption>Getting to know Group 7</caption>
                    <thead>
                        <tr>
                            <th scope="col">Member</th>
                            <th scope="col">Favourite Sport</th>
                            <th scope="col">Dream Job</th>
                            <th scope="col">Coffee or Tea?</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Mayassa Baloch</th>
                            <td>Tennis</td>
                            <td>Web Developer</td>
                            <td>Tea</td>
                        </tr>
                        <tr>
                            <th scope="row">Sammy</th>
                            <td>Basketball</td>
                            <td>Systems Infrastructure Engineer</td>
                            <td>Iced Coffee</td>
                        </tr>
                        <tr>
                            <th scope="row">Ziad</th>
                            <td>Football</td>
                            <td>Cybersecurity Analyst</td>
                            <td>Coffee</td>
                        </tr>
                        <tr>
                            <th scope="row">Adam</th>
                            <td>Swimming</td>
                            <td>Data Scientist</td>
                            <td>Green Tea</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </section>

            <p style="text-align: center; font-style: italic; color: #606060; margin: 3rem 0;">
                Thanks for getting to know Group 7!
            </p>

        </div>
    </main>
        <?php require __DIR__ . '/footer.inc'; ?>
</body>
</html>