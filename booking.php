<?php
include_once 'includes/config.php';
include_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$success_message = '';
$error_message = '';

// Обработка формы бронирования
if ($_POST) {
    $quest_id = $_POST['quest_id'] ?? '';
    $room_id = $_POST['room_id'] ?? '';
    $guest_name = $_POST['guest_name'] ?? '';
    $guest_email = $_POST['guest_email'] ?? '';
    $guest_phone = $_POST['guest_phone'] ?? '';
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $adults = $_POST['adults'] ?? '';
    $children = $_POST['children'] ?? 0;
    $special_requests = $_POST['special_requests'] ?? '';

    // Валидация
    if (empty($room_id) || empty($guest_name) || empty($guest_email) || 
        empty($guest_phone) || empty($check_in) || empty($check_out) || empty($adults)) {
        $error_message = "Пожалуйста, заполните все обязательные поля!";
    } else {
        // Проверяем доступность номера
        if (!checkRoomAvailability($db, $room_id, $check_in, $check_out)) {
            $error_message = "Номер недоступен на выбранные даты!";
        } else {
            // Получаем информацию о номере
            $room = getRoomById($db, $room_id);
            if ($room) {
                // Рассчитываем стоимость
                $total_amount = calculateTotalAmount($room['price'], $check_in, $check_out);
                
                // Создаем бронирование
                $booking_data = [
                    'room_id' => $room_id,
                    'guest_name' => $guest_name,
                    'guest_email' => $guest_email,
                    'guest_phone' => $guest_phone,
                    'check_in' => $check_in,
                    'check_out' => $check_out,
                    'adults' => $adults,
                    'children' => $children,
                    'special_requests' => $special_requests,
                    'total_amount' => $total_amount
                ];

                if (createBooking($db, $booking_data)) {
                    $success_message = "Бронирование успешно создано! Стоимость: " . $total_amount . " руб.";
                    // Очищаем форму
                    $_POST = [];
                } else {
                    $error_message = "Ошибка при создании бронирования!";
                }
            } else {
                $error_message = "Номер не найден!";
            }
        }
    }
}

$rooms = getRooms($db);
$selected_room_id = $_GET['room_id'] ?? ($_POST['room_id'] ?? '');
?>

<?php include_once 'includes/header.php'; ?>

<section class="booking">
    <div class="container">
        <h2>Забронировать номер</h2>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="post" class="booking-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="room_id">Тип номера *</label>
                    <select id="room_id" name="room_id" required>
                        <option value="">Выберите тип номера</option>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?php echo $room['id']; ?>" 
                                <?php echo ($selected_room_id == $room['id']) ? 'selected' : ''; ?>>
                                <?php echo $room['name']; ?> - <?php echo $room['price']; ?> руб./ночь
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adults">К-во взрослых*</label>
                    <input id="adults" name="adults" required>
                </div>
                                <div class="form-group">
                    <label for="adults">К-во детей*</label>
                    <input id="children" name="children" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="check_in">Дата заезда *</label>
                    <input type="date" id="check_in" name="check_in" 
                           value="<?php echo $_POST['check_in'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="check_out">Дата выезда *</label>
                    <input type="date" id="check_out" name="check_out" 
                           value="<?php echo $_POST['check_out'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="guest_name">Имя *</label>
                    <input type="text" id="guest_name" name="guest_name" 
                           value="<?php echo $_POST['guest_name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="guest_phone">Телефон *</label>
                    <input type="tel" id="guest_phone" name="guest_phone" 
                           value="<?php echo $_POST['guest_phone'] ?? ''; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="guest_email">Email *</label>
                <input type="email" id="guest_email" name="guest_email" 
                       value="<?php echo $_POST['guest_email'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="special_requests">Дополнительные пожелания</label>
                <textarea id="special_requests" name="special_requests" rows="4"><?php echo $_POST['special_requests'] ?? ''; ?></textarea>
            </div>

            <button type="submit" class="btn">Забронировать</button>
        </form>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>