
<?php
// Start a session to manage the user's login information.
session_start();

// Connect to the Explore Grenada database.
require_once "db.php";

// Create a variable to store registration messages.
$message = "";

// Check whether the registration form was submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect and clean the information entered by the user.
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Check that all fields have been completed.
    if ($full_name == "" || $email == "" || $password == "") {
        $message = "Please complete all fields.";

    // Check that the email address is valid.
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    // Make sure the password has at least 8 characters.
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";

    } else {

        // Check whether the email is already registered.
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            // Prevent users from registering with an existing email.
            $message = "This email address is already registered.";

        } else {

            // Securely hash the password before storing it.
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare a query to insert the new user's information.
            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $full_name,
                $email,
                $hashed_password
            );

            // Save the new account in the database.
            if ($stmt->execute()) {
                $message = "Registration successful! You can now log in.";
            } else {
                $message = "Registration failed. Please try again.";
            }

            // Close the database statement.
            $stmt->close();
        }

        // Close the email-check statement.
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set character encoding and mobile responsiveness. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Explore Grenada</title>

    <!-- Connect the registration page to the website stylesheet. -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">

    <!-- Registration form container. -->
    <div class="login-container">

        <h1>Explore Grenada</h1>
        <p class="tagline">Discover the Spice Isle</p>

        <h2>Create an Account</h2>
        <p>Register to explore Grenada with us.</p>

        <!-- Display registration success or error messages. -->
        <?php if ($message != ""): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <!-- Form sends registration details to this page. -->
        <form action="register.php" method="POST">

            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name"
                   placeholder="Enter your full name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Create a password" required>

            <button type="submit">Register</button>

        </form>

        <!-- Link existing users back to the login page. -->
        <p class="register-link">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

</body>
</html>
