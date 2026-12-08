<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/search.php';

/**
 * Escape text for safe HTML output.
 */
function h($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}

/**
 * Render newline-separated items as HTML <li> elements.
 */
function render_job_list($text)
{
    $lines = preg_split('/\r\n|\r|\n/', (string) $text);
    $html = '';
    foreach ($lines as $line) {
        $item = trim($line);
        if ($item !== '') {
            $html .= '<li>' . h($item) . "</li>\n";
        }
    }
    return $html;
}

/**
 * Format a YYYY-MM-DD date string for display, falling back to the raw value.
 */
function format_closing_date($date_str)
{
    $dt = DateTime::createFromFormat('Y-m-d', trim((string) $date_str));
    if ($dt !== false) {
        return $dt->format('j F Y');
    }
    return (string) $date_str;
}

$search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
$jobs = array();
$db_error = '';

try {
    $conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);
    if (!$conn) {
        $db_error = 'Could not connect to the database. Please check that MySQL/MariaDB is running.';
    } else {
        $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'jobs'");
        if ($table_check && mysqli_num_rows($table_check) === 0) {
            mysqli_free_result($table_check);
            execute_sql_file('/sql/jobs.sql', __FILE__);
        } elseif ($table_check) {
            mysqli_free_result($table_check);
        }
        $jobs = search_jobs($conn, $search);
        mysqli_close($conn);
    }
} catch (mysqli_sql_exception $e) {
    $db_error = 'Database error while loading jobs. Please ensure MySQL/MariaDB is running.';
    $db_errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Careers at MatchFit: current vacancies for a Front-End Developer and a UX/UI Designer.">
  <meta name="keywords" content="MatchFit, jobs, careers, web developer, UX designer, sports, fitness">
  <meta name="author" content="Adam Sadfi (106197830), Group 7">
  <link rel="stylesheet" href="styles/style.css">
  <title>Jobs | MatchFit Sports</title>
  <style>
/* ===== MATCHFIT JOBS PAGE ===== */

main#main-content {
    max-width: 1100px;
    margin: 0 auto;
    padding: 2rem;
}

/* Banner */
.banner {
    background: linear-gradient(135deg, #6557ff, #2818c7);
    color: white;
    padding: 40px;
    border-radius: 30px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(72, 52, 212, 0.35);
    margin-bottom: 2.5rem;
}

.banner h1 {
    color: white;
    font-size: 48px;
    margin: 0 0 0.75rem;
}

.banner p {
    color: #ffffff;
    font-size: 1.2rem;
    margin: 0;
}

/* Two-column layout: content + aside */
.jobs-layout {
    display: flex;
    gap: 2rem;
    align-items: flex-start;
}

.jobs-layout .content {
    flex: 1;
    min-width: 0;
}

/* Section titles scoped to main */
main#main-content h2 {
    color: #2818c7;
    font-size: 2rem;
    margin-top: 2.5rem;
    margin-bottom: 1.25rem;
    border-left: 6px solid #4f46ff;
    border-bottom: none;
    padding-left: 15px;
    padding-bottom: 0;
}

#intro h2 {
    margin-top: 0;
}

/* In-page jobs search bar */
.jobs-search {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    align-items: center;
    background: white;
    padding: 0.9rem 1.1rem;
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    margin-bottom: 1.5rem;
}

.jobs-search input[type="search"] {
    flex: 1;
    min-width: 200px;
    padding: 0.65rem 1rem 0.65rem 2.4rem;
    border: 1px solid #d5d7ef;
    border-radius: 999px;
    font-size: 1rem;
    background-image: url("styles/images/search-icon.png");
    background-repeat: no-repeat;
    background-position: 12px center;
    background-size: 1rem 1rem;
}

.jobs-search input[type="search"]:focus {
    border-color: #4231ff;
    box-shadow: 0 0 0 3px rgba(66, 49, 255, 0.45);
}

.jobs-search button {
    background: linear-gradient(135deg, #5b50ff, #2a18d3);
    color: white;
    border: none;
    padding: 0.65rem 1.4rem;
    border-radius: 999px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    transition: 0.25s;
}

.jobs-search button:hover {
    background: linear-gradient(135deg, #2a18d3, #180cb5);
}

.clear-search {
    color: #2818c7;
    font-weight: bold;
    text-decoration: underline;
    padding: 0.35rem 0.5rem;
}

.search-status,
.no-results {
    background: #f8f8ff;
    border-left: 4px solid #4f46ff;
    padding: 0.85rem 1.1rem;
    border-radius: 0 12px 12px 0;
    margin-bottom: 1.5rem;
}

/* Job cards */
article.job {
    position: relative;
    overflow: hidden;
    background: white;
    padding: 35px;
    margin-bottom: 35px;
    border-radius: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border-top: 6px solid #4f46ff;
}

article.job::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #6d5dfc, #3d2cff, #6d5dfc);
}

article.job:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(76, 70, 255, 0.2);
}

article.job h3 {
    color: #2c2c8d;
    font-size: 30px;
    margin-top: 0;
}

article.job h4 {
    color: #4f46ff;
    margin-top: 25px;
    margin-bottom: 10px;
    font-size: 1.1rem;
}

article.job ul {
    padding-left: 25px;
}

article.job li {
    margin-bottom: 8px;
    line-height: 1.6;
}

.ref-number {
    /* Darkened from #ff6b35, which was 2.83:1 on white */
    color: #C2410C;
    font-weight: bold;
    font-size: 20px;
}

article.job dl {
    background: #f8f8ff;
    padding: 20px;
    border-radius: 15px;
    margin: 20px 0;
}

article.job dt {
    font-weight: bold;
    color: #2818c7;
    margin-top: 0;
}

article.job dd {
    margin-bottom: 12px;
    margin-left: 0;
}

article.job dd:last-child {
    margin-bottom: 0;
}

/* Apply button */
article.job p a[href*="apply"] {
    display: block;
    width: fit-content;
    margin: 25px auto 0;
    padding: 14px 28px;
    text-decoration: none;
    color: white;
    background: linear-gradient(135deg, #5b50ff, #2a18d3);
    border-radius: 999px;
    transition: 0.3s;
    font-weight: bold;
}

article.job a[href*="apply"]:hover {
    background: linear-gradient(135deg, #2a18d3, #180cb5);
    transform: scale(1.05);
}

main#main-content strong {
    color: #2818c7;
}

/* Was #ff6b35, changed for better acesibiltiy */
a:focus,
button:focus {
    outline: 3px solid #000000;
    outline-offset: 3px;
}

/* Aside */
aside#jobs-aside {
    width: 280px;
    flex-shrink: 0;
    padding: 20px;
    border: 2px solid #4f46e5;
    border-radius: 16px;
    background-color: #f8f9ff;
    box-sizing: border-box;
}

aside#jobs-aside h2,
aside#jobs-aside h3 {
    color: #4f46e5;
    margin-top: 0;
    border-left: none;
    padding-left: 0;
    font-size: 1.35rem;
}

aside#jobs-aside ol {
    padding-left: 20px;
}

aside#jobs-aside li {
    margin-bottom: 10px;
    line-height: 1.5;
}

@media (max-width: 900px) {
    .jobs-layout {
        flex-direction: column;
    }

    aside#jobs-aside {
        width: 100%;
    }
}

@media (max-width: 768px) {
    main#main-content {
        padding: 20px;
    }

    .banner {
        padding: 30px 20px;
    }

    .banner h1 {
        font-size: 36px;
    }

    article.job {
        padding: 25px;
    }

    article.job h3 {
        font-size: 24px;
    }
}

@media (prefers-reduced-motion: reduce) {
    article.job,
    article.job a[href*="apply"] {
        transition: none;
    }

    article.job:hover,
    article.job a[href*="apply"]:hover {
        transform: none;
    }
}
  </style>
</head>
<body>

<?php require_once __DIR__ . '/header.inc'; ?>

  <main id="main-content">
    <section class="banner" aria-labelledby="careers">
      <h1 id="careers">Careers at MatchFit</h1>
      <p>Help us build the websites and apps that keep community sport moving.</p>
    </section>

    <div class="jobs-layout">
      <div class="content">

        <section id="intro" aria-labelledby="intro-header">
          <h2 id="intro-header">Join our digital team</h2>
          <p>
            MatchFit runs club memberships, event registration and fitness
            tracking for community sports clubs, coaches and their members.
            Our digital team builds the tools they use every week.
          </p>
          <!-- Inline CSS example (assessment requirement) -->
          <p style="font-weight: bold;">Applications for both roles close on 30 November 2026.</p>
        </section>

        <section id="vacancies" aria-labelledby="vacancies-header">
          <h2 id="vacancies-header">Current vacancies</h2>

          <form class="jobs-search" action="jobs.php" method="get" role="search" aria-label="Search vacancies">
            <label for="job-search" class="for-screenreader">Search jobs</label>
            <input
              type="search"
              id="job-search"
              name="search"
              value="<?= h($search) ?>"
              placeholder="Search jobs by title, keyword, skill, or reference..."
            >
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
              <a class="clear-search" href="jobs.php">Clear</a>
            <?php endif; ?>
          </form>

          <?php if ($db_error !== ''): ?>
            <p class="error" role="alert"><?= h($db_error) ?></p>
          <?php else: ?>
            <?php if ($search !== ''): ?>
              <p class="search-status">
                Showing <?= count($jobs) ?> <?= count($jobs) === 1 ? 'result' : 'results' ?> for &ldquo;<?= h($search) ?>&rdquo;.
              </p>
            <?php endif; ?>

            <?php if (empty($jobs)): ?>
              <p class="no-results">
                No jobs found<?= $search !== '' ? ' matching &ldquo;' . h($search) . '&rdquo;' : '' ?>.
                <?php if ($search !== ''): ?>
                  <a href="jobs.php">Show all vacancies</a>.
                <?php endif; ?>
              </p>
            <?php else: ?>
              <?php foreach ($jobs as $row): ?>
                <article class="job">
                  <h3><?= h($row['title']) ?></h3>
                  <p><?= h($row['description']) ?></p>

                  <dl>
                    <dt>Reference number</dt>
                    <dd class="ref-number"><?= h($row['job_reference']) ?></dd>
                    <dt>Salary</dt>
                    <dd><?= h($row['salary']) ?></dd>
                    <dt>Reports to</dt>
                    <dd><?= h($row['reports_to']) ?></dd>
                    <dt>Closing date</dt>
                    <dd><?= h(format_closing_date($row['closing_date'])) ?></dd>
                  </dl>

                  <h4>Key responsibilities</h4>
                  <ul>
                    <?= render_job_list($row['key_responsibilities']) ?>
                  </ul>

                  <h4>Essential requirements</h4>
                  <ul>
                    <?= render_job_list($row['essential_requirements']) ?>
                  </ul>

                  <h4>Preferable requirements</h4>
                  <ul>
                    <?= render_job_list($row['preferable_requirements']) ?>
                  </ul>

                 /* Prefills the job reference from the jobs page Apply button to avoid the adjacent redundant links accessibility alerts */
                  <p><a class="button" href="apply.php?ref=<?= urlencode($row['job_reference']) ?>">Apply for <?= h($row['job_reference']) ?></a></p>
                </article>
              <?php endforeach; ?>
            <?php endif; ?>
          <?php endif; ?>
        </section>

        <section id="culture" aria-labelledby="company-culture-header">
          <h2 id="company-culture-header">Working at MatchFit</h2>
          <p>
            Our team works a hybrid week, finishes early on club game days and
            gets a free gym membership. Both roles are based in Melbourne.
          </p>
        </section>

      </div>

      <aside id="jobs-aside">
        <h2>How to apply</h2>
        <ol>
          <li>Pick the role that suits you.</li>
          <li>Note its five-character reference number.</li>
          <li>Fill in the form on the <a href="apply.php">Apply page</a>.</li>
          <li>We reply within two weeks.</li>
        </ol>
        <h3>Everyone is welcome</h3>
        <p>
          We encourage applications from Aboriginal and Torres Strait Islander
          peoples. Email us if you would like a chat before you apply.
        </p>
      </aside>
    </div>

  </main>

<?php require __DIR__ . '/footer.inc'; ?>

</body>
</html>
