<?php
$host = "db"; // nama service MySQL di docker-compose
$db   = "uts_microservices_intan";
$user = "utsuser";
$pass = "utspass";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(["error" => "Koneksi Gagal: " . $e->getMessage()]));
}
?>
