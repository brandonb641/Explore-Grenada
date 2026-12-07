
<?php
// Start a session to remember the logged-in user.
session_start();

// Connect to the Explore Grenada database.
require_once "db.php";

// Store any login error message.
$error = "";

// Check if the login form has been submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect the email and password entered by the user.
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Search the database for an account with the entered email.
    $stmt = $conn->prepare(
        "SELECT id, full_name, email, password FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    // Get the database search results.
    $result = $stmt->get_result();

    // Check whether an account with that email exists.
    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify the entered password against the stored password hash.
        if (password_verify($password, $user["password"])) {

            // Create a new session ID after successful login.
            session_regenerate_id(true);

            // Store the user's information in the session.
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];

            // Redirect the user to the homepage.
            header("Location: home.php");
            exit();

        } else {
            // Display an error if the password is incorrect.
            $error = "Incorrect email or password.";
        }

    } else {
        // Display an error if the email does not exist.
        $error = "Incorrect email or password.";
    }

    // Close the database statement.
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the character encoding and mobile responsiveness. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Explore Grenada</title>

    <!-- Connect the page to the website's CSS stylesheet. -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">

    <!-- Login form container. -->
    <div class="login-container">

        <h1>Explore Grenada</h1>
        <p class="tagline">Discover the Spice Isle</p>

        <h2>Welcome Back!</h2>
        <p>Please log in to continue.</p>

        <!-- Display an error message if login fails. -->
        <?php if ($error != ""): ?>
            <p style="color:red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <!-- Login form sends information to this same PHP page. -->
        <form action="login.php" method="POST">

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Enter your password" required>

            <button type="submit">Login</button>

        </form>

        <!-- Link new visitors to the registration page. -->
        <p class="register-link">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>
<script src="js/script.js"></script>
</body>
</html>
