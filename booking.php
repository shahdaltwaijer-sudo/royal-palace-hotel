<?php
include 'db.php';

if(isset($_POST['submit'])){
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $room_type = $_POST['room_type'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = $_POST['guests'];
    $booking_date = date("Y-m-d");

    $sql = "INSERT INTO bookings 
    (customer_name, phone, room_type, check_in, check_out, guests, booking_date)
    VALUES
    ('$customer_name', '$phone', '$room_type', '$check_in', '$check_out', '$guests', '$booking_date')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Booking Saved Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>Royal Palace Hotel</h2>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="rooms.php">Rooms</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>

<section class="hero">
    <h1>Book Your Room</h1>

    <form method="POST" onsubmit="return validateBooking()">
        <input type="text" name="customer_name" id="customer_name" placeholder="Your Name"><br><br>

        <input type="text" name="phone" id="phone" placeholder="Phone Number"><br><br>

        <select name="room_type" id="room_type">
            <option value="">Select Room</option>
            <option value="Single Room">Single Room</option>
            <option value="Double Room">Double Room</option>
            <option value="Suite Room">Suite Room</option>
        </select><br><br>

        <input type="date" name="check_in" id="check_in"><br><br>

        <input type="date" name="check_out" id="check_out"><br><br>

        <input type="number" name="guests" id="guests" placeholder="Number of Guests"><br><br>

        <input type="submit" name="submit" value="Confirm Booking" class="btn">
    </form>
</section>

<script src="script.js"></script>

</body>
</html>