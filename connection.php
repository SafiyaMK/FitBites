<?php
$conn = new mysqli("localhost", "root", "", "fit_bites");

if ($conn->connect_error) {
    die('Unable to connect: ' . $conn->connect_error);
}