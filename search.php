<?php
/**
 * Job search helper using mysqli prepared statements.
 *
 * Returns all rows from `jobs` when the search query is empty, or rows
 * matching the query via SQL LIKE across job fields when non-empty.
 */

/**
 * Fetch jobs from the database, optionally filtered by a search string.
 *
 * @param mysqli $conn Active MySQLi connection to the matchfit database.
 * @param string $search_term Raw search input from the user.
 * @return array<int, array<string, mixed>> Matching job rows.
 */
function search_jobs($conn, $search_term = '')
{
    $term = trim((string) $search_term);
    $rows = array();

    if ($term === '') {
        $sql = 'SELECT * FROM jobs';
        $stmt = mysqli_prepare($conn, $sql);
    } else {
        $sql = 'SELECT * FROM jobs
                WHERE job_reference LIKE ?
                   OR title LIKE ?
                   OR description LIKE ?
                   OR salary LIKE ?
                   OR reports_to LIKE ?
                   OR key_responsibilities LIKE ?
                   OR essential_requirements LIKE ?
                   OR preferable_requirements LIKE ?';
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            $like = '%' . $term . '%';
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssss',
                $like,
                $like,
                $like,
                $like,
                $like,
                $like,
                $like,
                $like
            );
        }
    }

    if (!$stmt) {
        return $rows;
    }

    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }
    }

    mysqli_stmt_close($stmt);
    return $rows;
}

if (isset($_SERVER['SCRIPT_NAME']) && basename($_SERVER['SCRIPT_NAME']) === 'search.php') {
    $query = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
    $target = 'jobs.php';
    if ($query !== '') {
        $target .= '?search=' . urlencode($query);
    }
    header('Location: ' . $target);
    exit;
}
