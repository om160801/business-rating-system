<?php
include __DIR__ . '/../db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$query = "UPDATE businesses 
          SET name='$name', address='$address', phone='$phone', email='$email'
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}