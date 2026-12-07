
<?php
// Start the session to check the visitor's login status.
session_start();

// Make sure only logged-in users can view this page.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set the character encoding and mobile responsiveness. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Explore Grenada</title>

    <!-- Connect the page to the website stylesheet. -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navigation bar allows users to move between pages. -->
    <header class="navbar">

        <div class="logo">
            Explore Grenada<span>.</span>
        </div>

        <nav>
            <a href="home.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="destinations.php">Destinations</a>
            <a href="packages.php">Packages & Contact</a>
            <a href="logout.php">Logout</a>
        </nav>

    </header>

    <!-- Introduction explaining what Explore Grenada is about. -->
    <section class="about-section">

        <p class="eyebrow">GET TO KNOW US</p>

        <h1>About Explore Grenada</h1>

        <p>
            Discover the Spice Isle with Explore Grenada!
            We are passionate about sharing the beauty,
            culture and unforgettable experiences of
            our beautiful Caribbean island.
        </p>

    </section>

    <!-- Section describing the organization's mission. -->
    <section class="mission-section">

        <h2>Our Mission</h2>

        <p>
            Our mission is to help visitors discover the
            best of Grenada by providing information about
            its beautiful destinations, exciting activities
            and unique cultural experiences.
        </p>

    </section>

    <!-- Section explaining why visitors should explore Grenada. -->
    <section class="why-section">

        <h2>Why Choose Grenada?</h2>

        <p>
            Grenada is known for its stunning beaches,
            lush rainforests, beautiful waterfalls,
            delicious spices and welcoming people.
            There is something special for everyone
            to discover.
        </p>

    </section>

    <!-- Website footer. -->
    <footer>
        <p>&copy; 2026 Explore Grenada. Discover the Spice Isle.</p>
    </footer>
<script src="js/script.js"></script>
</body>
</html>
