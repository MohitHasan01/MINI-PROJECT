<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $retype_new_password = $_POST["retype_new_password"];
    
    $errors = [];

    // Validation rules
    if ($new_password == $current_password) {
        $errors[] = "New Password should not be the same as the Current Password.";
    }
    
    if ($new_password != $retype_new_password) {
        $errors[] = "New Password must match with the Retyped Password.";
    }

    if (empty($errors)) {
        echo "Password changed successfully!";
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>