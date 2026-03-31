<?php
require_once 'db_config.php';

try {
    $sql = file_get_contents('database_setup.sql');
    
    if ($pdo->exec($sql)) {
        echo "<h1>Database Setup Successful!</h1>";
        echo "<p>All tables have been created successfully.</p>";
        echo "<ul>";
        echo "<li>farmers - Farmer information</li>";
        echo "<li>farms - Farm details</li>";
        echo "<li>crops - Crop records</li>";
        echo "<li>policies - Insurance policies</li>";
        echo "<li>payments - Payment records</li>";
        echo "<li>claims - Insurance claims</li>";
        echo "<li>admins - Admin users</li>";
        echo "</ul>";
        echo "<p><a href='index.html'>Go to Home Page</a></p>";
    }
} catch (PDOException $e) {
    echo "<h1>Database Setup Error</h1>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in db_config.php</p>";
}
?>
