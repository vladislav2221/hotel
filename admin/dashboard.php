<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
checkAdminAuth();

$database = new Database();
$db = $database->getConnection();

$bookings = getAllBookings($db);
$total_bookings = count($bookings);
$pending_bookings = count(array_filter($bookings, function($b) { return $b['status'] == 'pending'; }));
$confirmed_bookings = count(array_filter($bookings, function($b) { return $b['status'] == 'confirmed'; }));
$rooms = getRooms($db);
$total_rooms = count($rooms);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель управления - Гостиница "Элеганс"</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin">
    <div class="header">
        <div class="container">
            <h1>Панель управления</h1>
            <nav>
                <a href="dashboard.php">Дашборд</a>
                <a href="bookings.php">Управление бронированиями</a>
                <a href="rooms.php">Управление номерами</a>
                <a href="logout.php">Выйти</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <h2>Общая статистика</h2>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_bookings; ?></div>
                <div>Всего бронирований</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $pending_bookings; ?></div>
                <div>Ожидают подтверждения</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $confirmed_bookings; ?></div>
                <div>Подтвержденные</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_rooms; ?></div>
                <div>Всего номеров</div>
            </div>
        </div>

        <h2>Последние бронирования</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Гость</th>
                    <th>Номер</th>
                    <th>К-во гостей</th>
                    <th>Даты</th>
                    <th>Стоимость</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($bookings, 0, 5) as $booking): ?>
                <tr>
                    <td><?php echo $booking['id']; ?></td>
                    <td><?php echo $booking['guest_name']; ?></td>
                    <td><?php echo $booking['room_name']; ?></td>
                    <td><?php echo $booking['adults']; ?>взр.<br>
                     <?php echo $booking['children']; ?>дет.</td>
                    <td><?php echo $booking['check_in'] . ' - ' . $booking['check_out']; ?></td>
                    <td><?php echo $booking['total_amount']; ?> руб.</td>
                    <td>
                        <span class="status-<?php echo $booking['status']; ?>">
                            <?php 
                            $statuses = [
                                'pending' => 'Ожидает',
                                'confirmed' => 'Подтверждено',
                                'cancelled' => 'Отменено'
                            ];
                            echo $statuses[$booking['status']]; 
                            ?>
                        </span>
                    </td>
                    <td>
                        <a href="bookings.php?action=confirm&id=<?php echo $booking['id']; ?>" class="btn-sm btn-checked">Подтвердить</a>
                        <a href="bookings.php?action=cancel&id=<?php echo $booking['id']; ?>" class="btn-sm btn-danger">Отменить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>