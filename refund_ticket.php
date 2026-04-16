<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Не авторизован']);
    exit;
}

header('Content-Type: application/json');

$ticket_id = isset($_POST['ticket_id']) ? intval($_POST['ticket_id']) : 0;

if (!$ticket_id) {
    echo json_encode(['success' => false, 'error' => 'Не указан билет']);
    exit;
}

$stmt = $conn->prepare("UPDATE Bilety SET status = 'refunded' WHERE id_bileta = ? AND status = 'active'");
$stmt->bind_param("i", $ticket_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Билет возвращён']);
} else {
    echo json_encode(['success' => false, 'error' => 'Билет не найден или уже возвращён']);
}
?>