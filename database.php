<?php

$conn = new mysqli("localhost", "root", "", "starships info");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}