<?php
require_once 'includes/functions.php';
global $conn;

// Check the structure of the medical_records table
$result = $conn->query("DESCRIBE medical_records");
if ($result) {
    echo "<h2>Structure of medical_records table:</h2>";
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error: " . $conn->error;
}
?> 