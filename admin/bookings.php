<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
checkAdminAuth();

$database = new Database();
$db = $database->getConnection();

// Обработка действий
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $booking_id = $_GET['id'];
    
    if ($action == 'confirm') {
        updateBookingStatus($db, $booking_id, 'confirmed');
    } elseif ($action == 'cancel') {
        updateBookingStatus($db, $booking_id, 'cancelled');
    }
    
    redirect('bookings.php');
}

$bookings = getAllBookings($db);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление бронированиями</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin">
    <div class="header">
        <div class="container">
            <h1>Управление бронированиями</h1>
            <nav>
                <a href="dashboard.php">Дашборд</a>
                <a href="bookings.php">Управление бронированиями</a>
                <a href="rooms.php">Управление номерами</a>
                <a href="logout.php">Выйти</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Гость</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Номер</th>
                    <th>Даты</th>
                    <th>Гости</th>
                    <th>Стоимость</th>
                    <th>Статус</th>
                    <th>Дата создания</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo $booking['id']; ?></td>
                    <td><?php echo $booking['guest_name']; ?></td>
                    <td><?php echo $booking['guest_email']; ?></td>
                    <td><?php echo $booking['guest_phone']; ?></td>
                    <td><?php echo $booking['room_name']; ?></td>
                    <td><?php echo $booking['check_in'] . ' - ' . $booking['check_out']; ?></td>
                    <td><?php echo $booking['adults'] . ' взр.' . ($booking['children'] > 0 ? ', ' . $booking['children'] . ' дет.' : ''); ?></td>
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
                    <td><?php echo date('d.m.Y H:i', strtotime($booking['created_at'])); ?></td>
                    <td>
                        <?php if ($booking['status'] == 'pending'): ?>
                            <a href="?action=confirm&id=<?php echo $booking['id']; ?>" class="btn-sm">Подтвердить</a>
                            <a href="?action=cancel&id=<?php echo $booking['id']; ?>" class="btn-sm btn-danger">Отменить</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>