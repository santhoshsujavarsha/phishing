<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database connection
include 'connect.php'; // Adjust the path if necessary

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['name'];
    $reported_url = $_POST['url'];
    $reason = $_POST['reason'];

    // Check if the connection is successful
    if ($conn) {
        // Prepare the statement
        $stmt = $conn->prepare("INSERT INTO user_reported_urls (user_name, reported_url, reason) VALUES (?, ?, ?)");
        
        if (!$stmt) {
            die("Error preparing statement: " . $conn->error);
        }

        // Bind parameters
        $stmt->bind_param("sss", $user_name, $reported_url, $reason);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Report submitted successfully!";
        } else {
            echo "Error submitting report: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Database connection failed.";
    }

    // Close the connection
    $conn->close();
}

