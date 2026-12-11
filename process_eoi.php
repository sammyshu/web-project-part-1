<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.php");
    exit();
}

require_once("settings.php");
$conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);

if (!$conn) {
    die("A system error occurred. Please try again later.");
}

$has_jobs = mysqli_query($conn, "SHOW TABLES LIKE 'jobs'");
$jobs_missing = $has_jobs && mysqli_num_rows($has_jobs) === 0;
if ($has_jobs) {
    mysqli_free_result($has_jobs);
}
if ($jobs_missing) {
    mysqli_close($conn);
    execute_sql_file('/sql/jobs.sql', __FILE__);
    $conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);
}

$job_ref      = $_POST['job_ref'] ?? '';
$first_name   = $_POST['first_name'] ?? '';
$last_name    = $_POST['last_name'] ?? '';
$dob          = $_POST['dob'] ?? '';
$gender       = $_POST['gender'] ?? '';
$street       = $_POST['street'] ?? '';
$suburb       = $_POST['suburb'] ?? '';
$state        = $_POST['state'] ?? '';
$postcode     = $_POST['postcode'] ?? '';
$email        = $_POST['email'] ?? '';
$phone        = $_POST['phone'] ?? '';
$other_skills = $_POST['other_skills'] ?? '';
$skills_array = $_POST['skills'] ?? [];

$job_ref      = stripslashes(trim($job_ref));
$first_name   = stripslashes(trim($first_name));
$last_name    = stripslashes(trim($last_name));
$dob          = stripslashes(trim($dob));
$gender       = stripslashes(trim($gender));
$street       = stripslashes(trim($street));
$suburb       = stripslashes(trim($suburb));
$state        = stripslashes(trim($state));
$postcode     = stripslashes(trim($postcode));
$email        = stripslashes(trim($email));
$phone        = stripslashes(trim($phone));
$other_skills = stripslashes(trim($other_skills));

$skills = "";
if (!empty($skills_array)) {
    $clean_skills = [];
    foreach ($skills_array as $s) {
        $clean_skills[] = stripslashes(trim($s));
    }
    $skills = implode(", ", $clean_skills);
}

$errors = [];

$valid_states  = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];
$valid_genders = ['male', 'female'];
$valid_skills  = ['html-css', 'javascript', 'ui-design', 'database', 'content', 'project-management'];

if (empty($job_ref)) $errors[] = "Job reference is required.";
if (empty($first_name)) $errors[] = "First name is required.";
if (empty($last_name)) $errors[] = "Last name is required.";
if (empty($dob)) $errors[] = "Date of birth is required.";
if (empty($gender)) $errors[] = "Gender is required.";
if (empty($street)) $errors[] = "Street is required.";
if (empty($suburb)) $errors[] = "Suburb is required.";
if (empty($state)) $errors[] = "State is required.";
if (empty($postcode)) $errors[] = "Postcode is required.";
if (empty($email)) $errors[] = "Email is required.";
if (empty($phone)) $errors[] = "Phone is required.";
if (empty($skills)) $errors[] = "At least one skill must be selected.";

if (!empty($job_ref) && !preg_match("/^[A-Za-z0-9]{5}$/", $job_ref)) {
    $errors[] = "Job reference must be exactly 5 letters/numbers.";
}
if (!empty($first_name) && !preg_match("/^[A-Za-z][A-Za-z' \-]{0,19}$/", $first_name)) {
    $errors[] = "First name can only contain letters.";
}
if (!empty($last_name) && !preg_match("/^[A-Za-z][A-Za-z' \-]{0,19}$/", $last_name)) {
    $errors[] = "Last name can only contain letters.";
}
if (!empty($postcode) && !preg_match("/^[0-9]{4}$/", $postcode)) {
    $errors[] = "Postcode must be 4 digits.";
}
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}
if (!empty($phone) && !preg_match("/^[0-9]{8,12}$/", $phone)) {
    $errors[] = "Phone must be 8 to 12 digits.";
}

if (!empty($state) && !in_array($state, $valid_states, true)) {
    $errors[] = "State must be one of VIC, NSW, QLD, NT, WA, SA, TAS or ACT.";
}
if (!empty($gender) && !in_array($gender, $valid_genders, true)) {
    $errors[] = "Gender must be male or female.";
}
foreach ($skills_array as $posted_skill) {
    if (!in_array(stripslashes(trim($posted_skill)), $valid_skills, true)) {
        $errors[] = "One of the selected skills is not a valid option.";
        break;
    }
}

if (!empty($job_ref) && preg_match("/^[A-Za-z0-9]{5}$/", $job_ref)) {
    $ref_stmt = mysqli_prepare($conn, 'SELECT 1 FROM jobs WHERE job_reference = ?');
    if ($ref_stmt) {
        mysqli_stmt_bind_param($ref_stmt, 's', $job_ref);
        mysqli_stmt_execute($ref_stmt);
        mysqli_stmt_store_result($ref_stmt);
        if (mysqli_stmt_num_rows($ref_stmt) === 0) {
            $errors[] = "That job reference does not match a current vacancy.";
        }
        mysqli_stmt_close($ref_stmt);
    }
}

$dob_for_mysql = "";
if (!empty($dob)) {
    $date_parts = explode("/", $dob);
    if (count($date_parts) == 3 && checkdate((int)$date_parts[1], (int)$date_parts[0], (int)$date_parts[2])) {
        $dob_for_mysql = $date_parts[2] . "-" . $date_parts[1] . "-" . $date_parts[0];
        if ($dob_for_mysql > date('Y-m-d')) {
            $errors[] = "Date of birth cannot be in the future.";
        }
    } else {
        $errors[] = "Date of birth must be a valid dd/mm/yyyy date.";
    }
}

if (!empty($errors)) {
    function h($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Error - MatchFit</title>
        <link rel="stylesheet" href="styles/style.css">
    </head>
    <body>
        <?php include __DIR__ . '/header.inc'; ?>
        <main id="main-content" class="container">
            <h1>Error</h1>
            <div role="alert">
                <ul>
                    <?php foreach ($errors as $one_error) { echo '<li>' . h($one_error) . '</li>'; } ?>
                </ul>
            </div>
            <form class="apply-form" action="process_eoi.php" method="post" novalidate>
                <div class="form-field">
                    <label for="job-ref">Job reference number *</label>
                    <input type="text" id="job-ref" name="job_ref" value="<?php echo h($job_ref); ?>">
                </div>
                <div class="form-field">
                    <label for="first-name">First name *</label>
                    <input type="text" id="first-name" name="first_name" value="<?php echo h($first_name); ?>">
                </div>
                <div class="form-field">
                    <label for="last-name">Last name *</label>
                    <input type="text" id="last-name" name="last_name" value="<?php echo h($last_name); ?>">
                </div>
                <div class="form-field">
                    <label for="dob">Date of birth (dd/mm/yyyy) *</label>
                    <input type="text" id="dob" name="dob" value="<?php echo h($dob); ?>">
                </div>
                <fieldset class="form-field form-field--full">
                    <legend>Gender *</legend>
                    <div class="choice-group">
                        <label><input type="radio" name="gender" value="male" <?php if($gender == 'male') echo 'checked'; ?>> Male</label>
                        <label><input type="radio" name="gender" value="female" <?php if($gender == 'female') echo 'checked'; ?>> Female</label>
                    </div>
                </fieldset>
                <div class="form-field form-field--full">
                    <label for="street">Street address *</label>
                    <input type="text" id="street" name="street" value="<?php echo h($street); ?>">
                </div>
                <div class="form-field">
                    <label for="suburb">Suburb or town *</label>
                    <input type="text" id="suburb" name="suburb" value="<?php echo h($suburb); ?>">
                </div>
                <div class="form-field">
                    <label for="state">State *</label>
                    <select id="state" name="state">
                        <option value="">Select a state</option>
                        <?php
                        $states = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];
                        foreach ($states as $s) {
                            $selected = ($state == $s) ? 'selected' : '';
                            echo "<option value='$s' $selected>$s</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="postcode">Postcode *</label>
                    <input type="text" id="postcode" name="postcode" value="<?php echo h($postcode); ?>">
                </div>
                <div class="form-field">
                    <label for="email">Email address *</label>
                    <input type="text" id="email" name="email" value="<?php echo h($email); ?>">
                </div>
                <div class="form-field">
                    <label for="phone">Phone number *</label>
                    <input type="text" id="phone" name="phone" value="<?php echo h($phone); ?>">
                </div>
                <fieldset class="form-field form-field--full">
                    <legend>Skills *</legend>
                    <div class="choice-group">
                        <?php
                        $skill_opts = [
                            'html-css' => 'HTML and CSS',
                            'javascript' => 'JavaScript',
                            'ui-design' => 'UI and UX Design',
                            'database' => 'Database and SQL',
                            'content' => 'Content writing',
                            'project-management' => 'Project management'
                        ];
                        foreach ($skill_opts as $val => $label) {
                            $checked = in_array($val, $skills_array) ? 'checked' : '';
                            echo "<label><input type='checkbox' name='skills[]' value='$val' $checked> $label</label>";
                        }
                        ?>
                    </div>
                </fieldset>
                <div class="form-field form-field--full">
                    <label for="other-skills">Other skills or experience (optional)</label>
                    <textarea id="other-skills" name="other_skills" rows="4"><?php echo h($other_skills); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit application</button>
                </div>
            </form>
        </main>
        <?php include __DIR__ . '/footer.inc'; ?>
    </body>
    </html>
    <?php
    exit();
}

$create_table_query = "CREATE TABLE IF NOT EXISTS eoi (
    EOInumber INT AUTO_INCREMENT PRIMARY KEY,
    job_ref VARCHAR(5) NOT NULL,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    street VARCHAR(40) NOT NULL,
    suburb VARCHAR(40) NOT NULL,
    state VARCHAR(3) NOT NULL,
    postcode VARCHAR(4) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    skills TEXT NOT NULL,
    other_skills TEXT,
    status ENUM('New', 'Current', 'Final') DEFAULT 'New'
)";
mysqli_query($conn, $create_table_query);

$insert_query = "INSERT INTO eoi (job_ref, first_name, last_name, dob, gender, street, suburb, state, postcode, email, phone, skills, other_skills) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $insert_query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssssssssssss", 
        $job_ref, $first_name, $last_name, $dob_for_mysql, $gender, 
        $street, $suburb, $state, $postcode, $email, $phone, $skills, $other_skills
    );

    if (mysqli_stmt_execute($stmt)) {
        $eoi_number = mysqli_insert_id($conn);
        $safe_first_name = htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8');
        $safe_eoi = htmlspecialchars($eoi_number, ENT_QUOTES, 'UTF-8');
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <title>Success</title>
            <link rel="stylesheet" href="styles/style.css">
        </head>
        <body style="text-align:center; padding: 50px; font-family: sans-serif;">
            <h1>Thank you, <?php echo $safe_first_name; ?>!</h1>
            <p>Your Expression of Interest has been received.</p>
            <h2>Your EOI Number is: <?php echo $safe_eoi; ?></h2>
            <p><a href="apply.php">Submit another application</a></p>
        </body>
        </html>
        <?php
    } else {
        echo "An error occurred while saving your application. Please try again later.";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "An error occurred while processing your request. Please try again later.";
}

mysqli_close($conn);
?>