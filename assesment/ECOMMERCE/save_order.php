<?php

$conn = new mysqli("localhost", "root", "", "fruit_store");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['customer'];
$items = $data['items'];
$total = $data['total'];

$sql = "INSERT INTO orders (customer_name, items, total)
        VALUES ('$name', '$items', '$total')";

if ($conn->query($sql) === TRUE) {
    echo "Successfully purchased order!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>