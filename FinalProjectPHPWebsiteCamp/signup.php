<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// function to validate user input strings
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$message = "";

// form Processing
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = cleanInput($_POST["username"]);
    $email = cleanInput($_POST["email"]);
    $experience = cleanInput($_POST["experience"]);

    // save registration info
    setcookie("registered_user", $username, time() + (86400 * 30), "/");

    // string manipulation demonstration
    $welcome_msg = "Thank you for registering, " . strtoupper($username) . "! Your profile email is " . strtolower($email) . ".";
    $message = "<div class='status-box success'><strong>" . $welcome_msg . "</strong> You can now log in.</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basecamp Trail Club - Membership Signup</title>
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
        p { margin-bottom: 20px; color: #495057; }

        form { background: #fdfdfd; padding: 30px; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.02); margin-top: 25px; }
        div.input-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #2c5e3b; }

        input[type="text"], input[type="email"], select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; background-color: #fff; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="email"]:focus, select:focus { outline: none; border-color: #2c5e3b; box-shadow: 0 0 0 3px rgba(44,94,59,0.15); }

        button { background: #2c5e3b; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #1e3f27; }

        .status-box { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        .status-box.success { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }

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
            <h1>Camper Membership Sign-Up</h1>

            <p>The Basecamp Trail Club membership form is designed for outdoor enthusiasts who want to officially register with our national network of wilderness campers. Our registration process collects basic details to help tailor event notifications and regional trail advisories to your experience level. Whether you camp out of a backpack, a rooftop tent, or a classic pop-up trailer, registering ensures you never miss a group gathering or critical safety update.</p>

            <p>Targeted specifically at solo travelers, families, and scout leaders seeking structured outdoor activities, our membership database pairs campers with local group leaders. By filling out the application form below, you contribute to a map of active outdoorspeople dedicated to conservation and mutual support on the trail. Your information is strictly used to customize your club dashboard and event checkins.</p>

            <p>To complete your signup, please select your primary camping experience level and create a unique member username. Once submitted, you will be granted immediate privileges to post on regional bulletin boards and RSVP for upcoming club expeditions. Complete the required fields below to secure your place in our next seasonal kick off event.</p>

            <?php echo $message; ?>

            <form method="POST" action="signup.php">
                <div class="input-group">
                    <label for="username">Camper Handle (Username):</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="experience">Experience Level:</label>
                    <select id="experience" name="experience">
                        <?php
                        $levels = ["Novice Camper", "Intermediate Backpacker", "Advanced Survivalist", "Expedition Leader"];
                        for ($i = 0; $i < count($levels); $i++) {
                            echo "<option value='" . $levels[$i] . "'>" . $levels[$i] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit">Complete Sign Up</button>
            </form>
        </div>

        <footer>
            &copy; 2026 Basecamp Trail Club. All rights reserved.
        </footer>
    </div>

</body>
</html>