<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$login_status = "";
$remembered_user = isset($_COOKIE["registered_user"]) ? $_COOKIE["registered_user"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST["username"]);
    $pass = trim($_POST["password"]);

    // logic for demonstration
    if (!empty($user) && !empty($pass)) {
        // set session cookie for user
        setcookie("active_session", $user, time() + 3600, "/");
        $login_status = "<div class='status-box success'>Success! Logged in as " . htmlspecialchars($user) . ".</div>";
    } else {
        $login_status = "<div class='status-box error'>Please enter both username and password.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basecamp Trail Club - Member Login</title>
    <style>
        * { box-sizing: border-box; }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.7; margin: 0; background-color: #f4f6f4; color: #333; }
        .wrapper { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        header { background: #2c5e3b; color: white; padding: 15px 30px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .brand { font-size: 1.25rem; font-weight: bold; color: white; text-decoration: none; }

        nav a { color: white; margin-left: 20px; text-decoration: none; font-weight: 600; transition: color 0.2s; }
        nav a:hover { color: #d4a373; text-decoration: underline; }
        .main-card { background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); margin-top: 25px; }

        h1 { color: #2c5e3b; margin-top: 0; font-size: 2.2rem; }
        h3 { color: #386641; border-bottom: 2px solid #e9ecef; padding-bottom: 8px; margin-top: 30px; }
        p { margin-bottom: 20px; color: #495057; }

        form { background: #fdfdfd; padding: 30px; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.02); margin-top: 25px; }
        div.input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #2c5e3b; }

        input[type="text"], input[type="password"] { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="password"]:focus { outline: none; border-color: #2c5e3b; box-shadow: 0 0 0 3px rgba(44,94,59,0.15); }

        button { background: #2c5e3b; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #1e3f27; }

        .status-box { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        .status-box.success { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .status-box.error { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }

        ul { background: #f8f9fa; padding: 20px 20px 20px 40px; border-radius: 6px; border: 1px solid #e9ecef; }
        li { margin-bottom: 8px; font-weight: 500; color: #2c5e3b; }
        footer { text-align: center; margin-top: 40px; color: #6c757d; font-size: 0.9rem; padding-bottom: 20px; }
    </style>
</head>
<body>

    <div class="wrapper">
        <header>
            <a href="index.php" class="brand">🌲 Basecamp Trail Club</a>
            <nav>
                <a href="index.php">Home</a>
                <a href="signup.php">Sign Up</a>
                <a href="login.php">Login</a>
            </nav>
        </header>

        <div class="main-card">
            <h1>Member Access Portal</h1>

            <p>Welcome to the Basecamp Trail Club secure authentication portal for registered members. This page allows active club members to safely access their profile settings, manage trip reservations, and post updates to community discussion boards. Logging in verifies your active membership status and opens up private member only resources.</p>

            <p>This access portal is built for verified club members who have already completed the account creation process on our signup page. By logging in regularly, you keep your activity status active, allowing event organizers to reach out with you easier for emergency weather alerts or last minute adjustments for trips. If you are visiting for the first time and do not have an account, please navigate to our registration page to create an account.</p>

            <p>Please enter your registered camper handle and password in the input fields provided below. If you enabled cookies during registration, your handle may automatically appear to fasten your logon. If you run into technical difficulties accessing your account, please reach out to our community support moderators for assistance.</p>

            <?php echo $login_status; ?>

            <form method="POST" action="login.php">
                <div class="input-group">
                    <label for="username">Camper Handle:</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($remembered_user); ?>" required>
                </div>
                <div class="input-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Log In</button>
            </form>

            <h3>Current Active Services</h3>
            <ul>
                <?php
                // loop through array of active features
                $services = ["Gear Swap Marketplace", "Trail Weather Alerts", "GPS Track Sharing"];
                $index = 0;
                while ($index < count($services)) {
                    echo "<li>" . $services[$index] . "</li>";
                    $index++;
                }
                ?>
            </ul>
        </div>

        <footer>
            &copy; 2026 Basecamp Trail Club. All rights reserved.
        </footer>
    </div>

</body>
</html>