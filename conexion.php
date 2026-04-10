<?php
$conn = new mysqli('localhost', 'root', '', 'lab2_db');
if ($conn->connect_error) die("Error: " . $conn->connect_error);
$conn->set_charset("utf8mb4");
