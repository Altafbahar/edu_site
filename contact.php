<?php
require_once 'config.php';

if (isset($_POST['submitbtn'])) {
    // Sanitize user input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['number']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!$email) {
        $responseMessage = "❌ Invalid email address.";
    } else {
        $mycon = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if (!$mycon) {
            $responseMessage = "❌ Connection failed: " . mysqli_connect_error();
        } else {
            $sql = "INSERT INTO application (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
            $ps = $mycon->prepare($sql);

            if (!$ps) {
                $responseMessage = "❌ Prepare failed: " . $mycon->error;
            } else {
                $ps->bind_param("sssss", $name, $email, $phone, $subject, $message);

                if ($ps->execute()) {
                    $responseMessage = "✅ Application has been submitted.";
                } else {
                    $responseMessage = "❌ Error submitting application: " . $ps->error;
                }

                $ps->close();
            }

            $mycon->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submission</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<nav class="navbar">
    <div class="logo">
        <img id="logo" src="assets/images/logo.jpg" alt="Logo" style="border-radius: 50%; width: 40px; height: 40px;">
    </div>
    <ul class="nav-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="index.html">About</a></li>
        <li><a href="index.html">Services</a></li>
        <li><a href="index.html">Contact</a></li>
    </ul>
    <div class="burger">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </div>
</nav>

<!-- Show response message -->
<?php if (isset($responseMessage)) : ?>
    <div style="padding: 20px; color: #333; text-align: center;">
        <strong><?php echo $responseMessage; ?></strong>
    </div>
<?php endif; ?>

<footer class="footer" style="margin-top: 650px;">
    <div class="footer-content">
        <p>&copy; 2025 Your Company. All rights reserved.</p>
        <div class="footer-links">
            <a href="privacy.html">Privacy Policy</a>
            <a href="terms.html">Terms of Service</a>
        </div>
    </div>
</footer>
<script src="script1.js"></script>
</body>
</html>
