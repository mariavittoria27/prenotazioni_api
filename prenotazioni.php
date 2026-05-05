<?php
include("../config/db.php");

if (!isset($_GET['utente_id'])) {
    echo json_encode(["status" => "error"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT p.id, m.nome, m.specializzazione, p.data, p.ora
    FROM prenotazioni p
    JOIN medici m ON p.medico_id = m.id
    WHERE p.utente_id = ?
");

$stmt->bind_param("i", $_GET['utente_id']);
$stmt->execute();

$result = $stmt->get_result();

echo json_encode($result->fetch_all(MYSQLI_ASSOC));
?>