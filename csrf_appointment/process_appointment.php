<?php
session_start();
require_once 'config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Appointment</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Check if token exists in POST
    if (!isset($_POST['csrf_token'])) {
        echo '<div class="error-message"><h3>CSRF token missing. Request blocked.</h3></div>';
        echo '<a href="appointment_form.php" class="btn">Go Back</a>';
        exit();
    }

    // 2. Validate Token
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo '<div class="error-message"><h3>Invalid CSRF token. Form rejected.</h3></div>';
        echo '<a href="appointment_form.php" class="btn">Go Back</a>';
        echo $_SESSION['csrf_token'];
        exit();
    }

    // 3. Process Form Data (only if token is valid)
    $name = $conn->real_escape_string($_POST['patient_name']);
    $email = $conn->real_escape_string($_POST['patient_email']);
    $mobile = $conn->real_escape_string($_POST['patient_mobile']);
    $date = $conn->real_escape_string($_POST['appointment_date']);
    $time = $conn->real_escape_string($_POST['appointment_time']);
    $reason = $conn->real_escape_string($_POST['reason']);

    // Check for empty fields
    if (empty($name) || empty($email) || empty($mobile) || empty($date) || empty($time) || empty($reason)) {
        echo '<div class="error-message">All fields are required.</div>';
    } else {
        $sql = "INSERT INTO appointments (patient_name, patient_email, patient_mobile, appointment_date, appointment_time, reason) 
                VALUES ('$name', '$email', '$mobile', '$date', '$time', '$reason')";

        if ($conn->query($sql) === TRUE) {
            $last_id = $conn->insert_id;
            echo '<div class="success-message">';
            echo '<h2>Appointment Booked Successfully!</h2>';
            echo '<p>Appointment ID: <strong>' . $last_id . '</strong></p>';
            echo '</div>';
            echo '<a href="index.php" class="btn">Back to Home</a>';
            echo '<br><br>';
            echo '<a href="logout.php" class="footer-link">Logout (Reset Session)</a>';
        } else {
            echo '<div class="error-message">Error: ' . $sql . '<br>' . $conn->error . '</div>';
            echo '<a href="appointment_form.php" class="btn">Try Again</a>';
        }
    }
} else {
    echo '<div class="error-message">Invalid Request Method.</div>';
}

$conn->close();
?>
        </div>
    </div>
</body>
</html>
