<?php
try {
    // подключаемся к серверу
    $conn = new PDO("mysql:host=localhost", "root", "");
    echo "Database connection established";
}
catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>