<?php

require 'connect.php';
require 'add.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


<div class="container">

    <h1>Student Management</h1>

    <a href="add.php" class="btn">Add Student</a>

    <h1>Festivals</h1>

    <form>
        <label>festival_name: </label>
        <input type="text" name="Festival name">

        <label> days: </label>
        <input type="number" name="days">

        <label> city_id </label>
        <input type="number" name="City id">

        <button id= 'submit'> submit </button>
    </form>

<?php
$server = "np03cs4a250037";
$user = "np03cs4a250037";
$pass = "2ukRBUNsEeLGMd";
$db= "np03cs4a250037";

// Create connection

$conn = new mysqli($server, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// SQL query template
$sql = "INSERT INTO exam_festivals (Festival_name, days, city_id) VALUES (?, ?, ?)";

// Prepare the SQL query template
if($stmt = $conn->prepare($sql)) {
  // Bind parameters
  $stmt->bind_param("sss", $Festival_name, $days, $city_id);

  // Set parameters and execute
  $Festival_name = "Diwali";
  $days = "5";
  $city_id= 1
  $stmt->execute();

  $Festival_name = "Christmas";
  $days = "5";
  $city_id= 2
  $stmt->execute();

  $Festival_name = "Diwali";
  $days = "5";
  $city_id= 3
  $stmt->execute();
  echo "New records created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$stmt->close();
$conn->close();
?>


</body>
</html>