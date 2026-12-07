
<?php
// Start the session to access the logged-in user's information.
session_start();

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"])) {

    // Redirect visitors who are not logged in.
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set the character encoding and make the page responsive. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home | Explore Grenada</title>

    <!-- Link the homepage to the website stylesheet. -->
    <link rel="stylesheet" href="/Explore%20Grenada/css/style.css">
</head>

<body>

    <!-- Website navigation bar. -->
    <header class="navbar">

        <div class="logo">
            Explore Grenada<span>.</span>
        </div>

        <!-- Navigation links connect the five main website pages. -->
        <nav>
            <a href="home.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="destinations.php">Destinations</a>
            <a href="packages.php">Packages & Contact</a>
            <a href="logout.php">Logout</a>
        </nav>

    </header>

    <!-- Main homepage hero section. -->
    <section class="hero">

        <div class="hero-content">

            <p class="eyebrow">WELCOME TO THE SPICE ISLE</p>

            <h1>Discover the Beauty of Grenada</h1>

            <p>
                Explore beautiful beaches, breathtaking waterfalls,
                lush rainforests and unforgettable island experiences.
            </p>

            <!-- Button takes visitors to the destinations page. -->
            <a href="destinations.php" class="hero-button">
                Explore Destinations
            </a>

        </div>

    </section>

    <!-- Welcome section introduces the website. -->
    <section class="welcome">

        <h2>Welcome to Explore Grenada!</h2>

        <!-- Display the name of the logged-in user safely. -->
        <p>
            Hello,
            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
            Welcome to your island adventure.
        </p>

        <p>
            Discover the culture, natural beauty and attractions
            that make Grenada a special Caribbean destination.
        </p>

    </section>

    <!-- Website footer. -->
    <footer>
        <p>&copy; 2026 Explore Grenada. Discover the Spice Isle.</p>
    </footer>
<script src="js/script.js"></script>
</body>
</html>
