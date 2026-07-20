<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);

    // Simple validation
    if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "<h2 style='color:green;'>✔ Form submitted successfully.</h2>";

        echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";

    } else {

        echo "<h2 style='color:red;'>✘ Invalid input. Please try again.</h2>";

    }

} else {

    echo "<h2 style='color:red;'>✘ Invalid request.</h2>";

}

?>