<?php
$mysqli = new mysqli("127.0.0.1", "root", "");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
$mysqli->query("CREATE DATABASE IF NOT EXISTS silapan_db");
$mysqli->close();
echo "Database created successfully\n";
