<!DOCTYPE html>
<html>
<head>
    <title>Profile Picture Upload</title>
</head>
<body>

<h2>PROFILE PICTURE</h2>

<?php
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile_picture"])) {
    $file = $_FILES["profile_picture"];
    $fileName = $file["name"];
    $fileTmpName = $file["tmp_name"];
    $fileSize = $file["size"];
    $fileError = $file["error"];

    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileError === 0) {
        if (in_array($fileExt, $allowedExtensions)) {
            if ($fileSize <= 4 * 1024 * 1024) { // 4MB
                $uploadPath = "uploads/" . uniqid("IMG_", true) . "." . $fileExt;

                // Make sure uploads/ folder exists
                if (!is_dir("uploads")) {
                    mkdir("uploads", 0755, true);
                }

                if (move_uploaded_file($fileTmpName, $uploadPath)) {
                    $success = "Profile picture uploaded successfully!";
                } else {
                    $error = "Failed to upload the file.";
                }
            } else {
                $error = "File size exceeds 4MB.";
            }
        } else {
            $error = "Only JPG, JPEG, or PNG formats are allowed.";
        }
    } else {
        $error = "File upload error!";
    }
}
?>

<form method="post" action="" enctype="multipart/form-data">
    <input type="file" name="profile_picture" required><br><br>
    <input type="submit" value="Submit">
</form>

<?php
if (!empty($success)) {
    echo "<p style='color:green;'>$success</p>";
}
if (!empty($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

</body>
</html>
