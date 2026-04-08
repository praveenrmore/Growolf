<?php
include 'connection.php'; // Include your database connection file

// Fetch data from the orders table
$query = "SELECT * FROM orders";
$result = mysqli_query($conn, $query);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
