<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $errors = [];

    // Username validation
    if (strlen($username) < 2) {
        $errors[] = "User Name must contain at least two (2) characters.";
    }
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $username)) {
        $errors[] = "User Name can contain alpha numeric characters, period, dash or underscore only.";
    }

    // Password validation
    if (strlen($password) < 8) {
        $errors[] = "Password must not be less than eight (8) characters.";
    }
    if (!preg_match('/[(@#$%)]/', $password)) {
        $errors[] = "Password must contain at least one of the special characters (@, #, $, %)";
    }

    if (empty($errors)) {
        echo "Login successful!";
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>