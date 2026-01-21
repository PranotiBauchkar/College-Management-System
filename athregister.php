<?php
// Database connection
$servername = "localhost";  // Your database server, e.g. 'localhost'
$username = "root";         // Your database username
$password = "";             // Your database password
$dbname = "grwpt_website";          // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and capture form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $sports = mysqli_real_escape_string($conn, $_POST['sports']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $division = mysqli_real_escape_string($conn, $_POST['division']);

    // SQL query to insert form data into the 'students' table
    $sql = "INSERT INTO athstudents (name, email, age, mobile, sports, class, division) 
            VALUES ('$name', '$email', '$age', '$mobile', '$sports', '$class', '$division')";

    // Execute query and check if insertion is successful
    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


// Close the database connection
$conn->close();
?>
