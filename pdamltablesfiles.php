<?php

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
) ENGINE=MyISAM;";

// Create 'predictvoterturnout' table
$sql_predict = "CREATE TABLE IF NOT EXISTS predictvoterturnout (
    area_id INT(11) NOT NULL AUTO_INCREMENT,
    area_name VARCHAR(100) NOT NULL,
    pridect_state VARCHAR(100) NOT NULL,
    useremail VARCHAR(100) DEFAULT NULL,
    prev_turnout_2015 FLOAT NOT NULL DEFAULT 0,
    prev_turnout_2019 FLOAT NOT NULL DEFAULT 0,
    registered_voters INT NOT NULL DEFAULT 0,
    votes_cast INT NOT NULL DEFAULT 0,
    literacy_rate FLOAT NOT NULL DEFAULT 0,
    unemployment_rate FLOAT NOT NULL DEFAULT 0,
    median_income FLOAT NOT NULL DEFAULT 0,
    urban FLOAT NOT NULL DEFAULT 0,
    security_index FLOAT NOT NULL DEFAULT 0,
    party_competitiveness FLOAT NOT NULL DEFAULT 0,
    PRIMARY KEY (area_id)
) ENGINE=MyISAM;";
?>
