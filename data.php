<?php
$conn = new mysqli("localhost", "root", "", "webtest");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>