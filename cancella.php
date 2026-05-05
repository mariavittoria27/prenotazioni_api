<?php
include("../config/db.php");

if (!isset($_GET['id'])) {
    echo json_encode(["status" => "error"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM prenotazioni WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();

echo json_encode(["status" => "success"]);
?>