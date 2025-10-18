<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['password'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$data['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($data['password'], $user['password'])) {
            echo json_encode([
                "success" => true, // ✅ tambahkan ini
                "message" => "Login berhasil",
                "user" => [
                    "id" => $user['id'],
                    "username" => $user['username'],
                    "created_at" => $user['created_at']
                ]
            ]);
        } else {
            echo json_encode([
                "success" => false, 
                "message" => "Password salah"
            ]);
        }
    } else {
        echo json_encode([
            "success" => false, 
            "message" => "Username tidak ditemukan"
        ]);
    }
} else {
    echo json_encode([
        "success" => false, 
        "message" => "Username dan password wajib diisi"
    ]);
}
?>
