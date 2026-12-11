<?php

session_start();

require_once 'settings.php';

try {
    $conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);

    $has_users = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    $needs_setup = $has_users && mysqli_num_rows($has_users) === 0;
    if ($has_users) {
        mysqli_free_result($has_users);
    }
    mysqli_close($conn);

    if ($needs_setup) {
        execute_sql_file('/sql/users.sql', __FILE__);
    }
} catch (mysqli_sql_exception $e) {
    $db_errors[] = $e->getMessage();
}

if (isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm  = isset($_POST['confirm']) ? $_POST['confirm'] : '';

    if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
        $error = 'Username must be 3 to 20 letters, numbers or underscores.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'The two passwords do not match.';
    } else {
        try {
            $conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);
            $stmt = mysqli_prepare($conn, 'INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'applicant';
            mysqli_stmt_bind_param($stmt, 'sss', $username, $hash, $role);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            session_regenerate_id(true);
            $_SESSION['user'] = $username;
            $_SESSION['login'] = 'applicant';
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $db_errors[] = $e->getMessage();
            if ($e->getCode() === 1062) {
                $error = 'That username is already taken.';
            } else {
                $error = 'The account could not be created. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Create a MatchFit Sports account"/>
    <meta name="author" content="Sammy Alabsi (106687632), Group 7"/>
    <link rel="stylesheet" href="styles/style.css">
    <title>Create account | MatchFit Sports</title>
</head>
<body>
<?php require_once __DIR__ . '/header.inc'; ?>
    <main id="main-content">
        <div class="container">
            <section aria-labelledby="signup-heading">
                <h1 id="signup-heading">Create an account</h1>
                <?php if ($error !== ''): ?>
                    <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <form class = "apply-form login-form" method="post" action="signup.php">
                    <div class = "form-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" required autocomplete="username">
                    </div>
                    <div class = "form-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password">
                    </div>
                    <div class = "form-field">
                        <label for="confirm">Confirm password</label>
                        <input type="password" id="confirm" name="confirm" required autocomplete="new-password">
                    </div>
                    <div class = "form-actions">
                        <button class="btn-primary" type="submit">Create account</button>
                        <a href="login.php" class="btn-primary" style="margin-left: 1rem; background-color: var(--hover-color); color: var(--logo-blue);">Already have an account?</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
    <?php require __DIR__ . '/footer.inc'; ?>
</body>
</html>
