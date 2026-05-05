<?php
echo "INIZIO";

require_once(__DIR__ . "/../config/db.php");

echo " - DOPO DB - ";

$result = $conn->query("SELECT * FROM medici");

echo " - QUERY FATTA - ";

$data = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($data);
?>