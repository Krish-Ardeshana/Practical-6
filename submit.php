<?php
// Check if form submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    // Function to sanitize input
    function sanitize($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    // Retrieve and sanitize form data
    $name     = sanitize($_POST["name"]);
    $email    = sanitize($_POST["email"]);
    $phone    = sanitize($_POST["phone"]);
    $password = sanitize($_POST["password"]);

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        header("Location: error.html");
        exit();
    }

    // Optional: Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: error.html");
        exit();
    }

    // Store data in a file
    $data = "$name | $email | $phone | $password\n";
    $file = "data.txt";

    // Save data
    if (file_put_contents($file, $data, FILE_APPEND)) {
        header("Location: success.html");
    } else {
        header("Location: error.html");
    }
    exit();
} else {
    // If not POST request
    header("Location: error.html");
    exit();
}
?>
