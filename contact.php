<?php
// Start the session and check that the visitor is logged in.
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Connect to the Explore Grenada database.
require_once "db.php";

$success = "";
$error = "";

// Process the form when the visitor submits it.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    // Check that all fields contain information.
    if ($name == "" || $email == "" || $message == "") {
        $error = "Please complete all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } else {

        // Prepare the database query.
        $stmt = $conn->prepare(
            "INSERT INTO messages (name, email, message)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "Thank you! Your message has been sent.";
        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Explore Grenada</title>
    <link rel="stylesheet" href="/Explore%20Grenada/css/style.css">
</head>

<body>

    <section class="contact-section">
        <h2>Contact Explore Grenada</h2>

        <?php if ($success != ""): ?>
            <p style="color: green;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <p><a href="packages.php">Return to Packages & Contact</a></p>
    </section>

</body>
</html>