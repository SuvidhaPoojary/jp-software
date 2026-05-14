<?php
$conn = new mysqli("localhost", "root", "", "jp_software_db");

if ($conn->connect_error) {
    die("Connection failed");
}
?>