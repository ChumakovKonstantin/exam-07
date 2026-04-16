<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header('Location: auth.php');
    exit;
}

// Получение статистики
$stats = ['reysy' => 0, 'bilety' => 0, 'passazhiry' => 0, 'samolety' => 0];

$result = $conn->query("SELECT COUNT(*) as count FROM Reysy");
if ($result && $result->num_rows > 0) $stats['reysy'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM Bilety WHERE status = 'active'");
if ($result && $result->num_rows > 0) $stats['bilety'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM Passazhiry");
if ($result && $result->num_rows > 0) $stats['passazhiry'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM Samolety WHERE status = 'active'");
if ($result && $result->num_rows > 0) $stats['samolety'] = $result->fetch_assoc()['count'];

// Получение списка рейсов
$reysy = $conn->query("
    SELECT 
        r.id_reysa,
        r.nomer_reysa,
        r.vremya_otpravleniya,
        r.vremya_pribytiya,
        a1.gorod as gorod_otpravleniya,
        a1.kod_iata as kod_otpravleniya,
        a2.gorod as gorod_pribytiya,
        a2.kod_iata as kod_pribytiya,
        s.model,
        r.status
    FROM Reysy r
    JOIN Aeroporty a1 ON r.id_aeroporta_otpravleniya = a1.id_aeroporta
    JOIN Aeroporty a2 ON r.id_aeroporta_pribytiya = a2.id_aeroporta
    JOIN Samolety s ON r.id_samoleta = s.id_samoleta
    ORDER BY r.vremya_otpravleniya
");

// Получение списка билетов
$bilety = $conn->query("
    SELECT 
        b.id_bileta,
        r.nomer_reysa,
        a1.gorod as gorod_otpravleniya,
        a2.gorod as gorod_pribytiya,
        r.vremya_otpravleniya,
        b.mesto,
        b.klass,
        b.cena_na_moment_pokupki,
        p.fio,
        p.pasport_dannye,
        b.status,
        b.data_pokupki
    FROM Bilety b
    JOIN Reysy r ON b.id_reysa = r.id_reysa
    JOIN Aeroporty a1 ON r.id_aeroporta_otpravleniya = a1.id_aeroporta
    JOIN Aeroporty a2 ON r.id_aeroporta_pribytiya = a2.id_aeroporta
    JOIN Passazhiry p ON b.id_passazhira = p.id_passazhira
    ORDER BY b.data_pokupki DESC
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авиакомпания - Панель управления</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <h2>✈️ AeroFlot</h2>
            <p>Управление авиакомпанией</p>
        </div>
        <nav class="nav">
            <button class="nav-btn active" data-tab="dashboard">
                <span class="icon">📊</span> <span>Дашборд</span>
            </button>
            <button class="nav-btn" data-tab="flights">
                <span class="icon">✈️</span> <span>Рейсы</span>
            </button>
            <button class="nav-btn" data-tab="buy">
                <span class="icon">🎫</span> <span>Купить билет</span>
            </button>
            <button class="nav-btn" data-tab="tickets">
                <span class="icon">🎟️</span> <span>Билеты</span>
            </button>
            <button class="nav-btn" data-tab="passengers">
                <span class="icon">👥</span> <span>Пассажиры</span>
            </button>
            <button class="nav-btn" data-tab="aircraft">
                <span class="icon">🛩️</span> <span>Самолёты</span>
            </button>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php'">
            <span class="icon">🚪</span> <span>Выход</span>
        </button>
    </aside>

    <main class="main-content">
        <!-- Дашборд -->
        <div id="dashboard" class="content-section active">
            <h1 style="margin-bottom: 30px;">📊 Панель управления</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>✈️ Рейсы</h3>
                    <div class="stat-number"><?php echo $stats['reysy']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>🎫 Проданные билеты</h3>
                    <div class="stat-number"><?php echo $stats['bilety']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>👥 Пассажиры</h3>
                    <div class="stat-number"><?php echo $stats['passazhiry']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>🛩️ Самолёты</h3>
                    <div class="stat-number"><?php echo $stats['samolety']; ?></div>
                </div>
            </div>
            
            <div class="table-container">
                <h3 style="padding: 20px 20px 0 20px;">✈️ Ближайшие рейсы</h3>
                <table>
                    <thead>
                        <tr><th>Рейс</th><th>Откуда</th><th>Куда</th><th>Время вылета</th><th>Самолёт</th><th>Статус</th></tr>
                    </thead>
                    <tbody>
                        <?php if ($reysy && $reysy->num_rows > 0): ?>
                            <?php while ($row = $reysy->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nomer_reysa']); ?></td>
                                    <td><?php echo htmlspecialchars($row['gorod_otpravleniya']); ?> (<?php echo $row['kod_otpravleniya']; ?>)</td>
                                    <td><?php echo htmlspecialchars($row['gorod_pribytiya']); ?> (<?php echo $row['kod_pribytiya']; ?>)</td>
                                    <td><?php echo $row['vremya_otpravleniya']; ?></td>
                                    <td><?php echo htmlspecialchars($row['model']); ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align: center;">Нет данных</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Рейсы -->
        <div id="flights" class="content-section">
            <h1 style="margin-bottom: 30px;">✈️ Список рейсов</h1>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>№ рейса</th><th>Откуда</th><th>Куда</th><th>Вылет</th><th>Прилёт</th><th>Самолёт</th><th>Цена (эконом)</th><th>Цена (бизнес)</th><th>Статус</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $all_flights = $conn->query("
                            SELECT 
                                r.nomer_reysa,
                                a1.gorod as gorod_otpravleniya,
                                a1.kod_iata as kod_otpravleniya,
                                a2.gorod as gorod_pribytiya,
                                a2.kod_iata as kod_pribytiya,
                                r.vremya_otpravleniya,
                                r.vremya_pribytiya,
                                s.model,
                                r.cena_ekonom,
                                r.cena_biznes,
                                r.status
                            FROM Reysy r
                            JOIN Aeroporty a1 ON r.id_aeroporta_otpravleniya = a1.id_aeroporta
                            JOIN Aeroporty a2 ON r.id_aeroporta_pribytiya = a2.id_aeroporta
                            JOIN Samolety s ON r.id_samoleta = s.id_samoleta
                            ORDER BY r.vremya_otpravleniya
                        ");
                        if ($all_flights && $all_flights->num_rows > 0):
                            while ($row = $all_flights->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nomer_reysa']); ?></td>
                                <td><?php echo htmlspecialchars($row['gorod_otpravleniya']); ?> (<?php echo $row['kod_otpravleniya']; ?>)</td>
                                <td><?php echo htmlspecialchars($row['gorod_pribytiya']); ?> (<?php echo $row['kod_pribytiya']; ?>)</td>
                                <td><?php echo $row['vremya_otpravleniya']; ?></td>
                                <td><?php echo $row['vremya_pribytiya']; ?></td>
                                <td><?php echo htmlspecialchars($row['model']); ?></td>
                                <td><?php echo number_format($row['cena_ekonom'], 0, '.', ' '); ?> ₽</td>
                                <td><?php echo number_format($row['cena_biznes'], 0, '.', ' '); ?> ₽</td>
                                <td><?php echo $row['status']; ?></td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr><td colspan="9" style="text-align: center;">Нет данных</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Покупка билета -->
        <div id="buy" class="content-section">
            <h1 style="margin-bottom: 30px;">🎫 Оформление билета</h1>
            <div class="form-card">
                <div class="form-group">
                    <label>✈️ Выберите рейс:</label>
                    <select id="flight_select">
                        <option value="">-- Выберите рейс --</option>
                    </select>
                </div>
                
                <div id="seats_scheme" style="margin-top: 30px;"></div>
                
                <div id="passenger_form" style="display: none; margin-top: 30px;">
                    <h3>👤 Данные пассажира</h3>
                    <div class="row-2">
                        <div class="form-group">
                            <label>ФИО *:</label>
                            <input type="text" id="fio" placeholder="Иванов Иван Иванович">
                        </div>
                        <div class="form-group">
                            <label>Паспортные данные *:</label>
                            <input type="text" id="pasport" placeholder="4510 123456">
                        </div>
                    </div>
                    <div class="row-2">
                        <div class="form-group">
                            <label>Телефон:</label>
                            <input type="text" id="telefon" placeholder="+7 (999) 123-45-67">
                        </div>
                        <div class="form-group">
                            <label>Email:</label>
                            <input type="email" id="email" placeholder="mail@example.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Класс:</label>
                        <select id="klass">
                            <option value="economy">Эконом</option>
                            <option value="business">Бизнес</option>
                        </select>
                    </div>
                    <button class="btn-primary" id="confirm_buy">Купить билет</button>
                </div>
            </div>
        </div>

        <!-- Билеты -->
        <div id="tickets" class="content-section">
            <h1 style="margin-bottom: 30px;">🎟️ Проданные билеты</h1>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>№ билета</th><th>Рейс</th><th>Маршрут</th><th>Время</th><th>Место</th><th>Класс</th><th>Пассажир</th><th>Цена</th><th>Статус</th><th>Действие</th></tr>
                    </thead>
                    <tbody>
                        <?php if ($bilety && $bilety->num_rows > 0): ?>
                            <?php while ($row = $bilety->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id_bileta']; ?></td>
                                    <td><?php echo htmlspecialchars($row['nomer_reysa']); ?></td>
                                    <td><?php echo htmlspecialchars($row['gorod_otpravleniya']); ?> → <?php echo htmlspecialchars($row['gorod_pribytiya']); ?></td>
                                    <td><?php echo $row['vremya_otpravleniya']; ?></td>
                                    <td><?php echo $row['mesto']; ?></td>
                                    <td><?php echo $row['klass'] == 'business' ? 'Бизнес' : 'Эконом'; ?></td>
                                    <td><?php echo htmlspecialchars($row['fio']); ?></td>
                                    <td><?php echo number_format($row['cena_na_moment_pokupki'], 0, '.', ' '); ?> ₽</td>
                                    <td>
                                        <?php
                                        if ($row['status'] == 'active') echo '✅ Активен';
                                        elseif ($row['status'] == 'refunded') echo '🔄 Возвращён';
                                        else echo '✈️ Использован';
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'active'): ?>
                                            <button class="btn-danger" onclick="refundTicket(<?php echo $row['id_bileta']; ?>)">Вернуть</button>
                                        <?php else: ?>
                                            <span style="color: #999;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="10" style="text-align: center;">Нет данных</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Пассажиры -->
        <div id="passengers" class="content-section">
            <h1 style="margin-bottom: 30px;">👥 Список пассажиров</h1>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>ID</th><th>ФИО</th><th>Паспорт</th><th>Телефон</th><th>Email</th><th>Дата рождения</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $passazhiry = $conn->query("SELECT * FROM Passazhiry ORDER BY fio");
                        if ($passazhiry && $passazhiry->num_rows > 0):
                            while ($row = $passazhiry->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo $row['id_passazhira']; ?></td>
                                <td><?php echo htmlspecialchars($row['fio']); ?></td>
                                <td><?php echo htmlspecialchars($row['pasport_dannye']); ?></td>
                                <td><?php echo htmlspecialchars($row['telefon']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo $row['data_rozhdeniya']; ?></td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr><td colspan="6" style="text-align: center;">Нет данных</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Самолёты -->
        <div id="aircraft" class="content-section">
            <h1 style="margin-bottom: 30px;">🛩️ Парк самолётов</h1>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Модель</th><th>Бортовой номер</th><th>Вместимость</th><th>Год выпуска</th><th>Статус</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $samolety = $conn->query("SELECT * FROM Samolety ORDER BY model");
                        if ($samolety && $samolety->num_rows > 0):
                            while ($row = $samolety->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo $row['id_samoleta']; ?></td>
                                <td><?php echo htmlspecialchars($row['model']); ?></td>
                                <td><?php echo htmlspecialchars($row['bortovoy_nomer']); ?></td>
                                <td><?php echo $row['vmesimost']; ?></td>
                                <td><?php echo $row['god_vypuska']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr><td colspan="6" style="text-align: center;">Нет данных</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        let selectedSeat = null;
        let currentFlightId = null;
        
        // Переключение вкладок
        $('.nav-btn').click(function() {
            $('.nav-btn').removeClass('active');
            $(this).addClass('active');
            const tab = $(this).data('tab');
            $('.content-section').removeClass('active');
            $('#' + tab).addClass('active');
        });
        
        // Загрузка списка рейсов
        function loadFlights() {
            $.get('get_flights.php', function(data) {
                const select = $('#flight_select');
                select.html('<option value="">-- Выберите рейс --</option>');
                if (data.length) {
                    data.forEach(flight => {
                        select.append(`<option value="${flight.id_reysa}">
                            ${flight.nomer_reysa} | ${flight.gorod_otpravleniya} (${flight.kod_otpravleniya}) → ${flight.gorod_pribytiya} (${flight.kod_pribytiya}) | ${flight.vremya_otpravleniya}
                        </option>`);
                    });
                }
            }, 'json');
        }
        
        // Загрузка схемы мест
        $('#flight_select').change(function() {
            const flightId = $(this).val();
            currentFlightId = flightId;
            if (flightId) {
                $.post('get_seats.php', { reyc_id: flightId }, function(data) {
                    if (data.error) {
                        showToast(data.error, 'error');
                        return;
                    }
                    renderSeats(data.capacity, data.booked_seats);
                    $('#passenger_form').show();
                }, 'json');
            } else {
                $('#seats_scheme').html('');
                $('#passenger_form').hide();
            }
        });
        
        function renderSeats(capacity, bookedSeats) {
            const rows = Math.ceil(capacity / 6);
            let html = '<div class="plane-scheme">';
            html += '<div class="cockpit">✈️ КАБИНА ПИЛОТА ✈️</div>';
            html += '<div class="seats-grid">';
            
            let seatCounter = 1;
            for (let row = 1; row <= rows; row++) {
                html += `<div class="seat-row">`;
                html += `<div class="row-label">Ряд ${row}</div>`;
                
                for (let col = 1; col <= 6 && seatCounter <= capacity; col++) {
                    const seatLetter = String.fromCharCode(64 + col);
                    const seatNumber = `${row}${seatLetter}`;
                    const isBooked = bookedSeats.includes(seatNumber);
                    
                    html += `<div class="seat ${isBooked ? 'booked' : ''}" data-seat="${seatNumber}" onclick="selectSeat(this, ${isBooked})">
                        ${seatNumber}
                    </div>`;
                    seatCounter++;
                }
                html += `</div>`;
            }
            
            html += `</div>`;
            html += `<div class="seat-legend">
                <div class="legend-item"><div class="legend-color" style="background: #2ecc71;"></div><span>Свободно</span></div>
                <div class="legend-item"><div class="legend-color" style="background: #f39c12;"></div><span>Выбрано</span></div>
                <div class="legend-item"><div class="legend-color" style="background: #e74c3c;"></div><span>Занято</span></div>
            </div></div>`;
            
            $('#seats_scheme').html(html);
        }
        
        function selectSeat(element, isBooked) {
            if (isBooked) {
                showToast('Это место уже занято!', 'error');
                return;
            }
            
            $('.seat').removeClass('selected');
            $(element).addClass('selected');
            selectedSeat = $(element).data('seat');
            showToast(`Выбрано место ${selectedSeat}`, 'success');
        }
        
        $('#confirm_buy').click(function() {
            if (!currentFlightId) {
                showToast('Выберите рейс!', 'error');
                return;
            }
            if (!selectedSeat) {
                showToast('Выберите место!', 'error');
                return;
            }
            
            const fio = $('#fio').val().trim();
            const pasport = $('#pasport').val().trim();
            
            if (!fio || !pasport) {
                showToast('Заполните ФИО и паспортные данные!', 'error');
                return;
            }
            
            $.post('buy_ticket.php', {
                reyc_id: currentFlightId,
                mesto: selectedSeat,
                klass: $('#klass').val(),
                fio: fio,
                pasport: pasport,
                telefon: $('#telefon').val(),
                email: $('#email').val()
            }, function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    $('#fio').val('');
                    $('#pasport').val('');
                    $('#telefon').val('');
                    $('#email').val('');
                    selectedSeat = null;
                    $('#flight_select').trigger('change');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(response.error, 'error');
                }
            }, 'json');
        });
        
        function refundTicket(ticketId) {
            if (confirm('Вернуть билет?')) {
                $.post('refund_ticket.php', { ticket_id: ticketId }, function(response) {
                    if (response.success) {
                        showToast('Билет возвращён', 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(response.error, 'error');
                    }
                }, 'json');
            }
        }
        
        function showToast(message, type) {
            const toast = $(`<div class="toast ${type}">${message}</div>`);
            $('body').append(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        // Загрузка рейсов при загрузке страницы
        loadFlights();
    </script>
</body>
</html>