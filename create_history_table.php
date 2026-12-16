<?php
// Direct database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dentalclinic";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Creating required tables</h2>";

// Create the appointment_history table
$sql = "
CREATE TABLE IF NOT EXISTS `appointment_history` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `appointment_id` int(11) NOT NULL,
    `action` varchar(50) NOT NULL,
    `performed_by` int(11) NOT NULL,
    `details` text DEFAULT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    KEY `appointment_id` (`appointment_id`),
    KEY `performed_by` (`performed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green'>✓ Table appointment_history created successfully</p>";
} else {
    echo "<p style='color:red'>✗ Error creating table: " . $conn->error . "</p>";
}

// Also check that messages table exists
$tableExists = $conn->query("SHOW TABLES LIKE 'messages'")->num_rows > 0;

if (!$tableExists) {
    // Create messages table
    $sql = "
    CREATE TABLE IF NOT EXISTS `messages` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `sender_id` int(11) NOT NULL,
        `receiver_id` int(11) NOT NULL,
        `subject` varchar(255) NOT NULL,
        `message` text NOT NULL,
        `related_to` varchar(50) DEFAULT NULL,
        `related_id` int(11) DEFAULT NULL,
        `is_read` tinyint(1) NOT NULL DEFAULT 0,
        `created_at` datetime NOT NULL,
        PRIMARY KEY (`id`),
        KEY `sender_id` (`sender_id`),
        KEY `receiver_id` (`receiver_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green'>✓ Table messages created successfully</p>";
    } else {
        echo "<p style='color:red'>✗ Error creating messages table: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color:blue'>ℹ Table messages already exists</p>";
}

echo "<div style='margin-top: 20px; padding: 10px; background-color: #f0f0f0; border-radius: 5px;'>";
echo "<p>Tables have been created successfully. You can now use the appointment approval, messaging, and other features.</p>";
echo "<p><a href='appointments.php' style='display: inline-block; padding: 10px 15px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px;'>Return to Appointments</a></p>";
echo "</div>";

// Close connection
$conn->close();
?> 