<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
/*
 * login.php - HR Manager Login Page (bản dùng thư mục inc/)
 */

session_start();

// Step 1: If already logged in, redirect to manage.php
if (isset($_SESSION["username"])) {
    header("Location: manage.php");
    exit();
}

$error = "";
$username = "";

// Step 2: If form submitted, validate credentials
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
            // 2b. Find the user in the database
            $stmt = mysqli_prepare($conn, "SELECT password FROM `user` WHERE username = ?");
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);   // null nếu không có user
            mysqli_stmt_close($stmt);

            // 2c. Check password
            $loginOK = false;

            if ($row) {
                $stored = $row["password"];
                // String hashing check: if the stored password is hashed, use password_verify(); if not, compare directly and rehash if correct.
                $isHashed = (password_get_info($stored)["algoName"] !== "unknown");

                if ($isHashed) {
                    // Stored password is hashed: verify using password_verify()
                    $loginOK = password_verify($password, $stored);
                } else {
                    // Stored password is not hashed: compare directly and rehash if correct
                    if (hash_equals($stored, $password)) {
                        $loginOK = true;
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $upd = mysqli_prepare($conn, "UPDATE `user` SET password = ? WHERE username = ?");
                        mysqli_stmt_bind_param($upd, "ss", $newHash, $username);
                        mysqli_stmt_execute($upd);
                        mysqli_stmt_close($upd);
                    }
                }
            }

            mysqli_close($conn);

            if ($loginOK) {
                session_regenerate_id(true);
                $_SESSION["username"] = $username;
                header("Location: manage.php");
                exit();
            } else {
                $error = "Incorrect username or password.";
            }
        }
    }
}

// Step 3: Display the login form
$pageTitle   = "Lumina Learn | HR Login";
$bodyClass   = "apply-page";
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
