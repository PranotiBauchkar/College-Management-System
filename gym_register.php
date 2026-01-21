<?php
// Database connection
$servername = "localhost"; // your database server
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "grwpt_website"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $division = mysqli_real_escape_string($conn, $_POST['division']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $gym_plan = mysqli_real_escape_string($conn, $_POST['gym_plan']);

    // Insert data into the database
    $sql = "INSERT INTO student_gym_registration (name, age, class, division, weight, gym_plan) 
            VALUES ('$name', '$age', '$class', '$division', '$weight', '$gym_plan')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
