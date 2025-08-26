<!DOCTYPE html>

<html>

<head>

<title> webRegistration Form</title>

</head>

<body>

<center><h2>Register Here</h2>

<form action="web.php" method="POST">

<label for="uname">Username:</label><br>

<input type="text" name="uname" placeholder="Username" required><br>

<label for="email">Email:</label><br>

<input type="email" name="email" placeholder="Email" required><br>

<label for="password">Password:</label><br>

<input type="password" name="password" placeholder="Password" required><br>

<label for="confirm_password">Confirm Password:</label><br>

<input type="password" name="confirm_password" placeholder="Confirm Password" required><br>

<label for="mobile">Mobile Number:</label><br>

<input type="tel" name="mobile" placeholder="Mobile Number" pattern="[0-9]{10}" required><br>

<label>Gender:</label><br>

<input type="radio" name="gender" value="Male" required>

<label for="male">Male</label>

<input type="radio" name= "gender" value="Female">

<label for="female">Female</label><br>

<label for="dob">Date of Birth:</label><br>

<input type="date" name="dob" required><br>

<label for="country">Select Country:</label><br>

<select name="country" required>

<option value="" disabled selected>---Select---</option>

<option values="USA">United States</option>

<option value="Canada" Canada</option>

<option value="India">India</option>

<option values="Australia">Australia</option>

<option value="UK">United Kingdom</option>

</select><br>

<label>

<input type="checkbox" name="terms" required>

I agree to the Terms and Conditions

</label><br>

<input type="submit" value="Register">

</form>

</center>

</body>

</html>
<?php
//php code web.php

$username=$_POST["uname"];

$Email=$_POST["email"];

$Password=$_POST["password"];

$MobileNumber=$_POST["mobile"];

$gender=$_POST["gender"];

$birth=$_POST["dob"];

$country=$_POST["country"];

$terms=$_POST["terms"];

echo "username:".$username."<br>";

echo "email:".$Email."<br>";

echo "Password: [hidden]<br>";

echo "mobile:".$MobileNumber."<br>";

echo "gender:".$gender."<br>";

echo "date of birth:".$birth."<br>";

echo "country: ".$country."<br>";

echo "Terms and Conditions are selected....".$terms;

?>



