<?php
// Make sure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || get_current_user_role() !== 'admin') {
    die("Permission denied");
}

global $conn;

// List all tables in the database
$tables_sql = "SHOW TABLES";
$tables_result = $conn->query($tables_sql);

echo "<h1>Database Foreign Key Constraints Check</h1>";

if ($tables_result) {
    $tables = array();
    while ($table_row = $tables_result->fetch_row()) {
        $tables[] = $table_row[0];
    }
    
    echo "<h2>Known Tables:</h2>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    echo "<h2>Foreign Key Constraints:</h2>";
    
    foreach ($tables as $table) {
        $create_table_sql = "SHOW CREATE TABLE `$table`";
        $create_table_result = $conn->query($create_table_sql);
        
        if ($create_table_result && $create_table_result->num_rows > 0) {
            $row = $create_table_result->fetch_assoc();
            if (isset($row['Create Table'])) {
                $create_table = $row['Create Table'];
                
                // Check if this table references users
                if (strpos($create_table, 'REFERENCES `users`') !== false) {
                    echo "<h3>Table: $table</h3>";
                    echo "<pre>" . htmlspecialchars($create_table) . "</pre>";
                    
                    // Extract foreign key constraints
                    preg_match_all('/CONSTRAINT\s+`([^`]+)`\s+FOREIGN\s+KEY\s+\(`([^`]+)`\)\s+REFERENCES\s+`users`/', $create_table, $matches);
                    
                    if (!empty($matches[0])) {
                        echo "<h4>Foreign keys referencing users:</h4>";
                        echo "<ul>";
                        for ($i = 0; $i < count($matches[0]); $i++) {
                            echo "<li>Constraint: <strong>{$matches[1][$i]}</strong>, Column: <strong>{$matches[2][$i]}</strong></li>";
                        }
                        echo "</ul>";
                    }
                }
            }
        }
    }
}
?> 