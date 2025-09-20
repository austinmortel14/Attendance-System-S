<!-- setup.php -->
<?php
require_once 'database.php';

try {
    // Read and execute schema file
    $schema = file_get_contents('schema.sql');
    $pdo->exec($schema);
    
    echo "Database setup completed successfully!<br>";
    echo "You can now <a href='index.php'>login to the system</a>.";
} catch (PDOException $e) {
    echo "Error setting up database: " . $e->getMessage();
}
?>