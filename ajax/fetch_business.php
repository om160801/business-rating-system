<?php
include '../db.php';

$query = "SELECT b.*, 
          IFNULL(AVG(r.rating), 0) as avg_rating
          FROM businesses b
          LEFT JOIN ratings r ON b.id = r.business_id
          GROUP BY b.id";

$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);