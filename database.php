<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "users_db";
    $conn = new mysqli($servername, $username, $password, $dbname);
    if($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $db = "CREATE DATABASE IF NOT EXISTS users_db";
    if(!$conn->query($db)) {
        die("Error creating database: " . $conn->error);
    }

    $table = "CREATE TABLE IF NOT EXISTS leaderboard (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    handle VARCHAR(30) NOT NULL,
    pass VARCHAR(30) NOT NULL,
    win INT NOT NULL,
    loss INT NOT NULL,
    rating INT NOT NULL,
    cur_state INT NOT NULL
    )";
    if(!$conn->query($table)) {
        die("Error creating table: " . $conn->error);
    }
 ?>