<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['email'], $data['password'])) {
    echo json_encode(["status" => "error", "message" => "Dati mancanti"]);
    exit;
}

$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO utenti (email, password) VALUES (?, ?)");

try {
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();

    echo json_encode(["status" => "success"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Email già esistente"]);
}
?>