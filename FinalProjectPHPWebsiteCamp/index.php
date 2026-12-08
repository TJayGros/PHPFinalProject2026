<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// records the users last visited timestamp, used our time
date_default_timezone_set("America/New_York");
setcookie("last_visit", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");

// PHP array and functions demonstration
$featured_activities = ["Trail Hiking & Navigation", "Campfire Cooking Workshops", "Stargazing & Astronomy", "Wilderness First Aid"];

function formatHeading($text) {
    return strtoupper(trim($text));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basecamp Trail Club - Home</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.7; margin: 0; background-color: #f4f6f4; color: #333; }
        .wrapper { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        header { background: #2c5e3b; color: white; padding: 15px 30px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .brand { font-size: 1.25rem; font-weight: bold; color: white; text-decoration: none; }

        nav a { color: white; margin-left: 20px; text-decoration: none; font-weight: 600; transition: color 0.2s; }
        nav a:hover { color: #d4a373; text-decoration: underline; }

        .main-card { background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); margin-top: 25px; }
        .cookie-banner { background: #e9ecef; border-left: 5px solid #2c5e3b; padding: 15px 20px; border-radius: 4px; margin-bottom: 25px; }

        h1 { color: #2c5e3b; margin-top: 0; font-size: 2.2rem; }
        h2 { color: #2c5e3b; border-bottom: 2px solid #e9ecef; padding-bottom: 8px; margin-top: 30px; font-size: 1.4rem; }
        h3 { color: #386641; }
        p { margin-bottom: 20px; color: #495057; }
        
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
            <h1>Welcome to Basecamp Trail Club</h1>

            <?php if(isset($_COOKIE["last_visit"])): ?>
                <div class="cookie-banner">
                    <p style="margin:0;"><strong>Welcome Back, Camper!</strong> Your last visit was on: <?php echo $_COOKIE["last_visit"]; ?></p>
                </div>
            <?php else: ?>
                <div class="cookie-banner">
                    <p style="margin:0;"><strong>Welcome First-Time Visitor!</strong> We have saved a cookie to welcome you on your next visit.</p>
                </div>
            <?php endif; ?>

            <h2><?php echo formatHeading("About Our Wilderness Community"); ?></h2>
            <p>Welcome to Basecamp Trail Club, the best online destination for campers, backpackers, and outdoor enthusiasts. Our mission is to connect people who share a love for the outdoors, adventure, and exploration. Whether you are standardizing your backcountry shelter setup or looking for new friends to tackle high-altitude ascents, Basecamp Trail Club provides the network and expertise you need to stay safe and connected.</p>

            <p>Our target audience includes beginner to expert outdoor explorers who desire a platform to organize trips, exchange safety advice, and share regional trail conditions. We recognize that logistics can be daunting, so our club simplifies trip planning by gathering experienced guides and local enthusiasts under one roof. Joining our community provides access to detailed trail guides, group excursions, and packing checklists verified by veteran outdoorsmen.</p>

            <p>By becoming a member today, you gain access to exclusive group campouts and our private community forum. We encourage all visitors to sign up for a membership account to unlock full benefits, participate in regional chapters, and connect with fellow trailblazers across the country. Take the next step in your outdoor journey by visiting our registration page and joining the club today.</p>

            <h3>Featured Club Activities</h3>
            <ul>
                <?php 
                // PHP loops
                foreach ($featured_activities as $activity) {
                    echo "<li>" . htmlspecialchars($activity) . "</li>";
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