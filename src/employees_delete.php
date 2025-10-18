<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(["message" => "Pegawai berhasil dihapus"]);
    } else {
        echo json_encode(["error" => "ID tidak ditemukan"]);
    }
} else {
    echo json_encode(["error" => "ID tidak ditemukan"]);
}
?>
