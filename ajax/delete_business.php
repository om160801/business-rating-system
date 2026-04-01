<?php
include __DIR__ . '/../db.php';

$id = $_POST['id'];

$query = "DELETE FROM businesses WHERE id = $id";

if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}