<!DOCTYPE html>
<html>
<head>
<title>Registration Form</title>
</head>
<body>
<fieldset style="width:420px;">
<legend><b>REGISTRATION</b></legend>
<form method="post" action="">
<table>
<tr>
<td>Name :</td>
<td><input type="text" name="name" value="<?php echo
isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"></td>
</tr>
<tr>
<td>Email :</td>
<td><input type="text" name="email" value="<?php echo
isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"></td>
</tr>
<tr>
<td>User Name :</td>
<td><input type="text" name="username" value="<?php echo
isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"></td>
</tr>
<tr>
<td>Password :</td>
<td><input type="password" name="password"></td>
</tr>
<tr>
<td>Confirm Password :</td>
<td><input type="password" name="confirm_password"></td>
</tr>
</table>
<br>
<fieldset>
<legend>Gender</legend>
<input type="radio" name="gender" value="Male" <?php
if(isset($_POST['gender']) && $_POST['gender']=="Male") echo "checked"; ?>> Male
<input type="radio" name="gender" value="Female" <?php
if(isset($_POST['gender']) && $_POST['gender']=="Female") echo "checked"; ?>>
Female
<input type="radio" name="gender" value="Other" <?php
if(isset($_POST['gender']) && $_POST['gender']=="Other") echo "checked"; ?>> Other
</fieldset>
<br>
<fieldset>
<legend>Date of Birth</legend>
<input type="text" name="day" size="2" placeholder="dd" value="<?php echo
isset($_POST['day']) ? htmlspecialchars($_POST['day']) : ''; ?>"> /
<input type="text" name="month" size="2" placeholder="mm" value="<?php
echo isset($_POST['month']) ? htmlspecialchars($_POST['month']) : ''; ?>"> /
<input type="text" name="year" size="4" placeholder="yyyy" value="<?php echo
isset($_POST['year']) ? htmlspecialchars($_POST['year']) : ''; ?>"> (dd/mm/yyyy)
</fieldset>
<br>
<input type="submit" name="submit" value="Submit">
<input type="reset" value="Reset">
</form>
<br>
<?php
if(isset($_POST['submit'])){
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$gender = isset($_POST['gender']) ? $_POST['gender'] : "";
$day = trim($_POST['day']);
$month = trim($_POST['month']);
$year = trim($_POST['year']);
$error = false;
if(empty($name) || strlen($name) < 2){
echo " Name must be at least 2 characters<br>";
$error = true;
}
if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
echo " Enter a valid email<br>";
$error = true;
}
if(empty($username)){
echo " User name is required<br>";
$error = true;
}
if(empty($password) || empty($confirm_password)){
echo " Password fields are required<br>";
$error = true;
}
elseif($password !== $confirm_password){
echo " Passwords do not match<br>";
$error = true;
}
if(empty($gender)){
echo " Please select a gender<br>";
$error = true;
}
if(empty($day) || empty($month) || empty($year)){
echo " Please enter full date of birth<br>";
$error = true;
}
elseif(!is_numeric($day) || !is_numeric($month) || !is_numeric($year)){
echo " Date of birth must be numbers<br>";
$error = true;
}
if(!$error){
echo "<br> Form submitted successfully!";
}
}
?>
</fieldset>
</body>
</html>