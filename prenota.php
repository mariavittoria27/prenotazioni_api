<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['utente_id'], $data['medico_id'], $data['data'], $data['ora'])) {
    echo json_encode(["status" => "error", "message" => "Dati mancanti"]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO prenotazioni (utente_id, medico_id, data, ora)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param(
    "iiss",
    $data['utente_id'],
    $data['medico_id'],
    $data['data'],
    $data['ora']
);

$stmt->execute();

echo json_encode(["status" => "success"]);
?>