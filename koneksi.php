<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$password = "";
$db = "inventory_db";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Koneksi database gagal: " . $conn->connect_error
    ]);
    exit();
}
?>
