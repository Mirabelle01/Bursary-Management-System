<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'machakos_bursary';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>