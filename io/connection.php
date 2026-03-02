<?php

$config = require 'config.php';

//Rappresentqa una connessione tra PHP e il database MySQL
$mysqli = new mysqli(
    hostname: $config['mysql_host'],
    username: $config['mysql_user'],
    password: $config['mysql_password'],
    database: $config['mysql_db']
);

unset($config);

if ($mysqli->connect_errno) {
    die($mysqli->connect_errno);
}

