<?php
include __DIR__ . '/../db.php';

$business_id = $_POST['business_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$rating = $_POST['rating'];

// CHECK EXISTING (email OR phone)
$checkQuery = "SELECT * FROM ratings 
               WHERE business_id = '$business_id' 
               AND (email = '$email' OR phone = '$phone')";

$result = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($result) > 0) {
    // UPDATE
    $updateQuery = "UPDATE ratings 
                    SET name='$name', rating='$rating' 
                    WHERE business_id='$business_id' 
                    AND (email='$email' OR phone='$phone')";
    
    mysqli_query($conn, $updateQuery);

} else {
    // INSERT
    $insertQuery = "INSERT INTO ratings (business_id, name, email, phone, rating)
                    VALUES ('$business_id', '$name', '$email', '$phone', '$rating')";
    
    mysqli_query($conn, $insertQuery);
}

// CALCULATE AVG
$avgQuery = "SELECT AVG(rating) as avg_rating 
             FROM ratings 
             WHERE business_id = '$business_id'";

$avgResult = mysqli_query($conn, $avgQuery);
$avgData = mysqli_fetch_assoc($avgResult);

echo json_encode([
    "status" => "success",
    "avg_rating" => round($avgData['avg_rating'], 1)
]);