<?php
$servername = "localhost";
$username = "root"; // XAMPP ရဲ့ default user
$password = "";     // XAMPP ရဲ့ default password က blank ပါ
$dbname = "glowlab_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>