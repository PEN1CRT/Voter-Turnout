<?php
$db_host = '127.0.0.1';
$db_username = 'root';
$db_password = '';
$db_name = 'pdamldatabase';
$db_port = 3307;

// Connect to MySQL server (without specifying database yet)
$conn = new mysqli($db_host, $db_username, $db_password, '', $db_port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`")) {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($db_name) or die("Error selecting database: " . $conn->error);

// Set charset
$conn->set_charset("utf8");

// Create 'usersaccess' table
$sql_users = "CREATE TABLE IF NOT EXISTS usersaccess (
    pin_id INT(11) NOT NULL AUTO_INCREMENT,
    userbmiskey VARCHAR(50) NOT NULL DEFAULT '',
    userfullname VARCHAR(90) NOT NULL DEFAULT '',
    username VARCHAR(90) NOT NULL DEFAULT '',
    userpassword VARCHAR(90) NOT NULL DEFAULT '',
    useremail VARCHAR(50) NOT NULL DEFAULT '',
    userdate VARCHAR(50) NOT NULL DEFAULT '',
    userprofilepic VARCHAR(50) NOT NULL DEFAULT '',
    accesslevel VARCHAR(50) NOT NULL DEFAULT '',
    statuslog VARCHAR(50) NOT NULL DEFAULT '',
    PRIMARY KEY(pin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($sql_users)) {
    die("Error creating table 'usersaccess': " . $conn->error);
}

// Create 'predictvoterturnout' table
$sql_predict = "CREATE TABLE IF NOT EXISTS predictvoterturnout (
    area_id INT(11) NOT NULL AUTO_INCREMENT,
    area_name VARCHAR(100) NOT NULL,
    pridect_state VARCHAR(100) NOT NULL,
    useremail VARCHAR(100) DEFAULT NULL,
    description VARCHAR(1000) NOT NULL,
    prev_turnout_2015 FLOAT NOT NULL DEFAULT 0,
    prev_turnout_2019 FLOAT NOT NULL DEFAULT 0,
    prev_turnout_2023 FLOAT NOT NULL DEFAULT 0,
    registered_voters INT NOT NULL DEFAULT 0,
    votes_cast INT NOT NULL DEFAULT 0,
    literacy_rate FLOAT NOT NULL DEFAULT 0,
    unemployment_rate FLOAT NOT NULL DEFAULT 0,
    median_income FLOAT NOT NULL DEFAULT 0,
    urban FLOAT NOT NULL DEFAULT 0,
    security_index FLOAT NOT NULL DEFAULT 0,
    party_competitiveness FLOAT NOT NULL DEFAULT 0,
    PRIMARY KEY(area_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($sql_predict)) {
    die("Error creating table 'predictvoterturnout': " . $conn->error);
}
?>
