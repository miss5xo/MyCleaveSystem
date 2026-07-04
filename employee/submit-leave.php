<?php
// Start session to access session variables
session_start();

// Database connection
require_once "../connection.php";

// Ensure the session variable is set and not null
if (isset($_SESSION['email_emp'])) {
    $email = $_SESSION['email_emp'];
} else {
    die("Error: Session email is not set.");
}

// Get form data
$start_date = $_POST['startDate'];
$end_date = $_POST['lastDate'];
$reason = $_POST['reason'];

// Insert the leave request into the database
$insert_leave = "INSERT INTO emp_leave (email, start_date, last_date, reason, status) 
                 VALUES ('$email', '$start_date', '$end_date', '$reason', 'pending')";

if (mysqli_query($conn, $insert_leave)) {
    header('Location: leave-status.php');
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
