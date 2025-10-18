<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once "config.php"; // pastikan di sini ada koneksi PDO $pdo

$data = json_decode(file_get_contents("php://input"), true);

if(!empty($data['username']) && !empty($data['password']) && !empty($data['email'])){
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute([
        $data['username'],
        password_hash($data['password'], PASSWORD_DEFAULT),
        $data['email']
    ]);
    echo json_encode(["message" => "User berhasil terdaftar"]);
} else {
    echo json_encode(["error" => "Semua field wajib diisi"]);
}
?>
