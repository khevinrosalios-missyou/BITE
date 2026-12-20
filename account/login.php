<?php
// Start or resume the session so a successful login can remember the user.
session_start();

// Keep a message for the page and track whether the database connected.
$errorMessage = '';
$databaseAvailable = true;

try {
    // Load the database connection from the shared configuration file.
    require_once __DIR__ . '/../config/database.php';
} catch (mysqli_sql_exception $exception) {
    // Log technical details for the developer, but show users a safe message.
    error_log('BITE login database connection failed: ' . $exception->getMessage());
    $databaseAvailable = false;
}

// Tell the user if the database is unavailable, including on the first page load.
if (!$databaseAvailable) {
    $errorMessage = 'Login is temporarily unavailable. Please try again later.';
}

// Process credentials only when the login form is submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read submitted fields; reject unexpected non-text values such as arrays.
    $usernameInput = $_POST['username'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';

    // Do not run a query if the database connection failed.
    if (!$databaseAvailable) {
        $errorMessage = 'Login is temporarily unavailable. Please try again later.';
    } elseif ($username === '' || $password === '') {
        // Server-side validation complements the browser's required fields.
        $errorMessage = 'Enter your username and password.';
    } else {
        try {
            // Look up one account. The ? placeholder keeps the username from
            // being treated as part of the SQL command.
            $statement = mysqli_prepare(
                $connection,
                'SELECT Id, name, pass, userRolr AS role FROM userdb WHERE name = ? LIMIT 1'
            );
            // Bind the username as text, then run the prepared query.
            mysqli_stmt_bind_param($statement, 's', $username);
            mysqli_stmt_execute($statement);
            // Read the matching account fields into these PHP variables.
            mysqli_stmt_bind_result($statement, $userId, $accountName, $passwordHash, $role);
            $accountFound = mysqli_stmt_fetch($statement);
            mysqli_stmt_close($statement);

            // New passwords are hashes; older records may still contain plain text.
            $passwordInfo = $accountFound ? password_get_info($passwordHash) : [];
            $passwordIsHashed = isset($passwordInfo['algo'])
                && $passwordInfo['algo'] !== null
                && $passwordInfo['algo'] !== 0;
            // Verify hashes securely, or compare legacy plain-text records safely.
            $passwordMatches = $accountFound && (
                $passwordIsHashed
                    ? password_verify($password, $passwordHash)
                    : hash_equals($passwordHash, $password)
            );
            // Normalize capitalization and whitespace before checking the role.
            $role = is_string($role) ? strtolower(trim($role)) : '';

            // Only allow known roles to continue into their respective portals.
            if (
                $passwordMatches
                && in_array($role, ['admin', 'custodian', 'student'], true)
            ) {
                // Upgrade a legacy plain-text password after it is confirmed.
                if (!$passwordIsHashed) {
                    $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateStatement = mysqli_prepare(
                        $connection,
                        'UPDATE userdb SET pass = ? WHERE Id = ?'
                    );
                    mysqli_stmt_bind_param($updateStatement, 'si', $newPasswordHash, $userId);
                    mysqli_stmt_execute($updateStatement);
                    mysqli_stmt_close($updateStatement);
                }

                // Replace the session ID to reduce the risk of session fixation.
                session_regenerate_id(true);
                // These values identify the logged-in user and their allowed role.
                $_SESSION['user_id'] = (int) $userId;
                $_SESSION['username'] = $accountName;
                $_SESSION['role'] = $role;

                // Send the user to the dashboard for the role stored in the account.
                header('Location: ../rolespages/' . $role . '/index.php?page=dashboard');
                exit;
            }

            // Use one generic message so the page does not reveal which field was wrong.
            $errorMessage = 'Invalid username or password.';
        } catch (mysqli_sql_exception $exception) {
            // Keep database details in the server log instead of exposing them in the page.
            error_log('BITE login query failed: ' . $exception->getMessage());
            $errorMessage = 'Login is temporarily unavailable. Please try again later.';
        }
    }
}

// Escape text before putting it into HTML to prevent injected markup or scripts.
$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!-- The browser displays this login page; PHP above handles submitted credentials. -->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <!-- Make the page scale correctly on phones and tablets. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Reuse the site's login and registration styles. -->
    <link rel="stylesheet" href="../css/login/sigin.css" />
    <title>BITE | Login</title>
  </head>

  <body>
    <div class="login-container">
      <!-- BITE page heading and brief instruction. -->
      <h1><span>B</span><span>ITE</span></h1>
      <p class="subtitle">Welcome back! Please login to continue.</p>

      <!-- Display validation or database errors returned by PHP. -->
      <?php if ($errorMessage !== ''): ?>
        <p class="login-error" role="alert"><?= $escape($errorMessage) ?></p>
      <?php endif; ?>

      <!-- Submit the fields to this PHP file using an HTTP POST request. -->
      <form id="login-form" method="post" action="login.php">
        <div class="content-container">
          <label for="name">Username</label>
          <!-- The name attribute is the key PHP reads from $_POST. -->
          <input
            type="text"
            id="name"
            name="username"
            placeholder="Enter your username"
            autocomplete="username"
            required
          />
        </div>

        <div class="content-container">
          <label for="pass">Password</label>
          <!-- Password input hides typed characters; autocomplete uses saved passwords. -->
          <input
            type="password"
            id="pass"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
          />
        </div>

        <div class="login-with-microsoft">
          <!-- Placeholder only: Microsoft sign-in is not connected yet. -->
          <a href="#">
            <img
              src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg"
              alt="Microsoft logo"
            />
            Continue with Microsoft
          </a>
        </div>

        <!-- Disable login submission when PHP could not connect to the database. -->
        <button type="submit"<?= $databaseAvailable ? '' : ' disabled' ?>>Login</button>
      </form>

      <!-- Link to the project's account-registration page. -->
      <p class="register-text">
        Don't have an account?
        <a href="signIN.php">Register</a>
      </p>
    </div>
  </body>
</html>
