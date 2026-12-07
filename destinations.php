
<?php
// Start the session to access the user's login information.
session_start();

// Protect this page from visitors who are not logged in.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set character encoding and mobile responsiveness. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Destinations | Explore Grenada</title>

    <!-- Connect the page to the website stylesheet. -->
    <link rel="stylesheet" href="/Explore%20Grenada/css/style.css">
</head>

<body>

    <!-- Navigation bar connects the main website pages. -->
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

    <!-- Introduction to Grenada's tourist attractions. -->
    <section class="destinations-intro">

        <p class="eyebrow">EXPLORE THE ISLAND</p>

        <h1>Discover Grenada</h1>

        <p>
            From beautiful beaches to breathtaking waterfalls,
            explore the unforgettable places that make Grenada special.
        </p>

    </section>

    <!-- Display the different tourist destinations in a grid. -->
    <section class="destination-grid">

        <!-- Destination card for Grand Anse Beach. -->
        <div class="destination-card">
            <img src="images/grand-anse.jpg"
                 alt="Beautiful Grand Anse Beach">

            <h2>Grand Anse Beach</h2>

            <p>
                Relax on soft white sand and enjoy the clear
                turquoise waters.
            </p>
        </div>

        <!-- Destination card for Annandale Waterfalls. -->
        <div class="destination-card">
            <img src="images/annandale-falls.jpg"
                 alt="Annandale Waterfalls surrounded by greenery">

            <h2>Annandale Waterfalls</h2>

            <p>
                Experience one of Grenada's beautiful
                tropical waterfalls.
            </p>
        </div>

        <!-- Destination card for Grand Etang. -->
        <div class="destination-card">
            <img src="images/grand-etang.jpg"
                 alt="Grand Etang rainforest and lake">

            <h2>Grand Etang</h2>

            <p>
                Explore lush rainforest, scenic trails
                and a stunning crater lake.
            </p>
        </div>

        <!-- Destination card for the Underwater Sculpture Park. -->
        <div class="destination-card">
            <img src="images/underwater-sculpture.jpg"
                 alt="Underwater sculptures in Grenada">

            <h2>Underwater Sculpture Park</h2>

            <p>
                Discover an extraordinary underwater
                world filled with sculptures.
            </p>
        </div>

    </section>

    <!-- Website footer. -->
    <footer>
        <p>&copy; 2026 Explore Grenada. Discover the Spice Isle.</p>
    </footer>
<script src="js/script.js"></script>
</body>
</html>
