<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "royal_hotel_db"
);

if(!$conn)
{   
    die("Connection Failed: " . mysqli_connect_error());
}
?>