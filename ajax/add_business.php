<?php
include '../db.php';

$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$query = "INSERT INTO businesses (name, address, phone, email)
          VALUES ('$name', '$address', '$phone', '$email')";

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}