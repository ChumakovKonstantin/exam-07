<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$query = "
    SELECT 
        r.id_reysa,
        r.nomer_reysa,
        r.vremya_otpravleniya,
        r.vremya_pribytiya,
        r.cena_ekonom,
        r.cena_biznes,
        a1.nazvanie as aeroport_otpravleniya,
        a1.gorod as gorod_otpravleniya,
        a1.kod_iata as kod_otpravleniya,
        a2.nazvanie as aeroport_pribytiya,
        a2.gorod as gorod_pribytiya,
        a2.kod_iata as kod_pribytiya,
        s.model,
        s.bortovoy_nomer,
        s.vmesimost
    FROM Reysy r
    JOIN Aeroporty a1 ON r.id_aeroporta_otpravleniya = a1.id_aeroporta
    JOIN Aeroporty a2 ON r.id_aeroporta_pribytiya = a2.id_aeroporta
    JOIN Samolety s ON r.id_samoleta = s.id_samoleta
    WHERE r.status = 'scheduled'
    ORDER BY r.vremya_otpravleniya
";

$result = $conn->query($query);
$flights = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $flights[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($flights);
?>