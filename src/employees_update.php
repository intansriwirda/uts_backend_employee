<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);

// Validasi input
if (!empty($data['id']) && !empty($data['name']) && !empty($data['position'])) {
    try {
        $stmt = $pdo->prepare("
            UPDATE employees 
            SET name = ?, 
                position = ?, 
                phone = ?, 
                email = ?, 
                address = ? 
            WHERE id = ?
        ");
        $success = $stmt->execute([
            $data['name'],
            $data['position'],
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['address'] ?? null,
            $data['id']
        ]);

        if ($success) {
            echo json_encode([
                "success" => true,
                "message" => "Pegawai berhasil diperbarui"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Gagal memperbarui data pegawai"
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "message" => "Kesalahan server: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak valid"
    ]);
}
?>
