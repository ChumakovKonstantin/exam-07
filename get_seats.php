<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$reyc_id = isset($_POST['reyc_id']) ? intval($_POST['reyc_id']) : 0;

if (!$reyc_id) {
    echo json_encode(['error' => 'Не выбран рейс']);
    exit;
}

// Получаем вместимость самолёта
$capacity_query = "
    SELECT s.vmesimost 
    FROM Reysy r
    JOIN Samolety s ON r.id_samoleta = s.id_samoleta
    WHERE r.id_reysa = ?
";
$stmt = $conn->prepare($capacity_query);
$stmt->bind_param("i", $reyc_id);
$stmt->execute();
$capacity_result = $stmt->get_result();
$capacity_data = $capacity_result->fetch_assoc();
$capacity = $capacity_data['vmesimost'];

// Получаем занятые места
$booked_query = "SELECT mesto FROM Bilety WHERE id_reysa = ? AND status IN ('active', 'used')";
$stmt = $conn->prepare($booked_query);
$stmt->bind_param("i", $reyc_id);
$stmt->execute();
$booked_result = $stmt->get_result();

$booked_seats = [];
while ($row = $booked_result->fetch_assoc()) {
    $booked_seats[] = $row['mesto'];
}

echo json_encode([
    'capacity' => $capacity,
    'booked_seats' => $booked_seats
]);
?>