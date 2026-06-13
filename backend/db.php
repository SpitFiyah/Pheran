<?php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "pheran_store"
);

if($conn->connect_error)
{
    die("Database Connection Failed");
}

session_start();
?>
