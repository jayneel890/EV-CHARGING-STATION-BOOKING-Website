<?php
session_start();
include 'config.php'; // Ensure this has $conn setup

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $vehicle_type = $_POST['vehicle_type'];
    $vehicle_number = $_POST['vehicle_number'];
    $address = $_POST['address'];

    $query = "INSERT INTO emergency_bookings (name, email, mobile, vehicle_type, vehicle_number, address)
              VALUES ('$name', '$email', '$mobile', '$vehicle_type', '$vehicle_number', '$address')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Emergency Service Booked Successfully!'); window.location.href='dashboard.php#emergency-services';</script>";
    } else {
        echo "<script>alert('Error Booking Service.'); window.history.back();</script>";
    }
}
?>
