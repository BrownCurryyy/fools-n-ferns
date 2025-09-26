<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fools_and_ferns";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$favorite = $_POST['favorite'];

// Insert into database
$sql = "INSERT INTO responses (name, address, phone, favorite)
        VALUES ('$name', '$address', '$phone', '$favorite')";

if ($conn->query($sql) !== TRUE) {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

// Redirect to thank you page
header("Location: thankyou.html");
exit();
?>
