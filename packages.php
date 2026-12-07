
<?php
// Start the session to check the visitor's login status.
session_start();

// Only logged-in users can access the packages page.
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

    <title>Packages & Contact | Explore Grenada</title>

    <!-- Connect the page to the website stylesheet. -->
    <link rel="stylesheet" href="/Explore%20Grenada/css/style.css">
</head>

<body>

    <!-- Navigation bar connects all main website pages. -->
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

    <!-- Introduction to the available travel packages. -->
    <section class="packages-intro">

        <p class="eyebrow">PLAN YOUR ADVENTURE</p>

        <h1>Explore Our Packages</h1>

        <p>
            Make your visit to Grenada unforgettable with
            experiences designed to help you discover the island.
        </p>

    </section>

    <!-- Display the travel packages offered by the organization. -->
    <section class="packages-section">

        <h2>Our Travel Packages</h2>

        <div class="package-grid">

            <!-- Beach Escape package. -->
            <div class="package-card">
                <h3>Beach Escape</h3>

                <p class="price">$250</p>

                <p>
                    Enjoy Grenada's beautiful beaches,
                    relaxing scenery and tropical sunshine.
                </p>
            </div>

            <!-- Nature Adventure package. -->
            <div class="package-card">
                <h3>Nature Adventure</h3>

                <p class="price">$350</p>

                <p>
                    Discover waterfalls, rainforest trails
                    and the natural beauty of Grand Etang.
                </p>
            </div>

            <!-- Island Discovery package. -->
            <div class="package-card">
                <h3>Island Discovery</h3>

                <p class="price">$450</p>

                <p>
                    Experience a little bit of everything,
                    from beautiful beaches to island attractions.
                </p>
            </div>

        </div>

        <!-- Explain that the prices are examples for the project. -->
        <p class="package-note">
            
        </p>

    </section>

    <!-- Contact section allows visitors to send enquiries. -->
    <section class="contact-section">

        <h2>Get In Touch</h2>

        <p>
            Have a question about visiting Grenada?
            Send us a message below!
        </p>

        <!-- Send contact information to contact.php for processing. -->
        <form action="contact.php" method="POST">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   placeholder="Enter your name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>

            <label for="message">Your Message</label>
            <textarea id="message" name="message"
                      placeholder="Write your message here..."
                      rows="5" required></textarea>

            <button type="submit">Send Message</button>

        </form>

    </section>

    <!-- Website footer. -->
    <footer>
        <p>&copy; 2026 Explore Grenada. Discover the Spice Isle.</p>
    </footer>
<script src="js/script.js"></script>
</body>
</html>
