<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
/*
 * login.php - HR Manager Login Page
 * ----------------------------------------------------------
 * This page allows HR managers to log in to the system.
 */

session_start();


// Step 1: If logged in, redirect to manage.php
if (isset($_SESSION["username"])) {
    header("Location: manage.php");
    exit();
}

// Step 1b: Initialize variables for form processing
$error = "";      // no error message yet
$username = "";   // keep the username entered for re-display in the input field

// Step 2: process the form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($username === "" || $password === "") {
        $error = "Please enter both username and password.";
    } else {
        // 2a. Connect to the database
        require_once("settings.php");
        $conn = @mysqli_connect($host, $user, $pwd, $sql_db);

        if (!$conn) {
            $error = "Unable to connect to the database.";
        } else {
            // 2b. Find the user by username (prepared statement anti SQL injection)
            $stmt = mysqli_prepare($conn, "SELECT password FROM `user` WHERE username = ?"); /*create a prepared statement */
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);   // null if no such user, or array with "password" key if found
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            // 2c. Check if user exists and password matches
            if ($row && $password === $row["password"]) {   // passwords are stored in plain text 
                session_regenerate_id(true);           // prevent session fixation attacks
                $_SESSION["username"] = $username;     // store username in session to remember the user
                header("Location: manage.php");
                exit();
            } else {
                $error = "Incorrect username or password.";
            }
        }
    }
}

// Step 3: display the page (reusing header, nav, footer)
$pageTitle   = "Lumina Learn | HR Login";
$bodyClass   = "apply-page";   // class for <body> tag
$currentPage = "";
include "inc/header.inc";
include "inc/nav.inc";
?>

<main id="login-main" style="max-width: 480px; margin: 48px auto; padding: 0 16px;">
    <section class="apply-form-panel">
        <div class="apply-form-heading">
            <h2>HR Manager Login</h2>
            <p>Please log in to manage Expressions of Interest (EOIs).</p>
        </div>

        <?php if ($error !== ""): ?>
            <p style="color: #b91c1c; font-weight: 700;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="apply-field" style="margin-bottom: 18px;">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required
                       value="<?php echo htmlspecialchars($username); ?>">
            </div>
            <div class="apply-field" style="margin-bottom: 24px;">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="button button-primary">Log in</button>
        </form>
    </section>
</main>

<?php include "inc/footer.inc"; ?>
