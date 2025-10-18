<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['name']) && !empty($data['position'])) {
    $stmt = $pdo->prepare("INSERT INTO employees (name, position, phone, email, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['position'], $data['phone'], $data['email'], $data['address']]);
    echo json_encode(["message" => "Pegawai berhasil ditambahkan"]);
} else {
    echo json_encode(["error" => "Data tidak lengkap"]);
}
?>
