<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Не авторизован']);
    exit;
}

header('Content-Type: application/json');

$reyc_id = isset($_POST['reyc_id']) ? intval($_POST['reyc_id']) : 0;
$mesto = isset($_POST['mesto']) ? trim($_POST['mesto']) : '';
$klass = isset($_POST['klass']) ? trim($_POST['klass']) : 'economy';
$fio = isset($_POST['fio']) ? trim($_POST['fio']) : '';
$pasport = isset($_POST['pasport']) ? trim($_POST['pasport']) : '';
$telefon = isset($_POST['telefon']) ? trim($_POST['telefon']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if (!$reyc_id || !$mesto || !$fio || !$pasport) {
    echo json_encode(['success' => false, 'error' => 'Заполните все обязательные поля']);
    exit;
}

try {
    // Проверка, что место свободно
    $check = $conn->prepare("SELECT id_bileta FROM Bilety WHERE id_reysa = ? AND mesto = ? AND status IN ('active', 'used')");
    $check->bind_param("is", $reyc_id, $mesto);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Это место уже занято на выбранный рейс!']);
        exit;
    }
    
    // Получаем цену рейса
    $price_query = $conn->prepare("SELECT cena_ekonom, cena_biznes FROM Reysy WHERE id_reysa = ?");
    $price_query->bind_param("i", $reyc_id);
    $price_query->execute();
    $price_result = $price_query->get_result();
    $prices = $price_result->fetch_assoc();
    
    $cena = ($klass == 'business') ? $prices['cena_biznes'] : $prices['cena_ekonom'];
    
    // Проверяем, существует ли уже пассажир
    $check_passenger = $conn->prepare("SELECT id_passazhira FROM Passazhiry WHERE pasport_dannye = ?");
    $check_passenger->bind_param("s", $pasport);
    $check_passenger->execute();
    $passenger_result = $check_passenger->get_result();
    
    if ($passenger_result->num_rows > 0) {
        $passenger = $passenger_result->fetch_assoc();
        $passenger_id = $passenger['id_passazhira'];
    } else {
        // Создаём нового пассажира
        $insert_passenger = $conn->prepare("INSERT INTO Passazhiry (fio, pasport_dannye, telefon, email) VALUES (?, ?, ?, ?)");
        $insert_passenger->bind_param("ssss", $fio, $pasport, $telefon, $email);
        $insert_passenger->execute();
        $passenger_id = $conn->insert_id;
    }
    
    // Покупка билета
    $status = 'active';
    $stmt = $conn->prepare("INSERT INTO Bilety (id_reysa, id_passazhira, mesto, klass, cena_na_moment_pokupki, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissds", $reyc_id, $passenger_id, $mesto, $klass, $cena, $status);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Билет успешно куплен!', 'ticket_id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Ошибка при покупке билета']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>