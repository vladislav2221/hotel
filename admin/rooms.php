<?php
include_once '../includes/config.php';
include_once '../includes/functions.php';
checkAdminAuth();

$database = new Database();
$db = $database->getConnection();

$success_message = '';
$error_message = '';

// Функции для работы с номерами
function getAllRooms($conn) {
    $query = "SELECT * FROM rooms ORDER BY price ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function createRoom($conn, $data) {
    $query = "INSERT INTO rooms (name, type, description, price, capacity, amenities, images, available) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    return $stmt->execute([
        $data['name'],
        $data['type'],
        $data['description'],
        $data['price'],
        $data['capacity'],
        $data['amenities'],
        $data['images'],
        $data['available']
    ]);
}

function updateRoom($conn, $id, $data) {
    $query = "UPDATE rooms SET name = ?, type = ?, description = ?, price = ?, 
              capacity = ?, amenities = ?, images = ?, available = ? WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    return $stmt->execute([
        $data['name'],
        $data['type'],
        $data['description'],
        $data['price'],
        $data['capacity'],
        $data['amenities'],
        $data['images'],
        $data['available'],
        $id
    ]);
}

function deleteRoom($conn, $id) {
    // Проверяем, есть ли активные бронирования для этого номера
    $check_query = "SELECT COUNT(*) as count FROM bookings WHERE room_id = ? AND status IN ('pending', 'confirmed')";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->execute([$id]);
    $result = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        return false; // Нельзя удалить номер с активными бронированиями
    }
    
    $query = "DELETE FROM rooms WHERE id = ?";
    $stmt = $conn->prepare($query);
    return $stmt->execute([$id]);
}

// Обработка действий
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'delete' && isset($_GET['id'])) {
        $room_id = $_GET['id'];
        if (deleteRoom($db, $room_id)) {
            $success_message = "Номер успешно удален!";
        } else {
            $error_message = "Нельзя удалить номер с активными бронированиями!";
        }
    } elseif ($action == 'toggle' && isset($_GET['id'])) {
        $room_id = $_GET['id'];
        $room = getRoomById($db, $room_id);
        if ($room) {
            $new_status = $room['available'] ? 0 : 1;
            $update_query = "UPDATE rooms SET available = ? WHERE id = ?";
            $stmt = $db->prepare($update_query);
            $stmt->execute([$new_status, $room_id]);
            $success_message = "Статус номера обновлен!";
        }
    }
}

// Обработка формы добавления/редактирования номера
if ($_POST) {
    $room_data = [
        'name' => $_POST['name'] ?? '',
        'type' => $_POST['type'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => $_POST['price'] ?? 0,
        'capacity' => $_POST['capacity'] ?? 1,
        'amenities' => $_POST['amenities'] ?? '',
        'images' => $_POST['images'] ?? '',
        'available' => isset($_POST['available']) ? 1 : 0
    ];
    
    // Валидация
    if (empty($room_data['name']) || empty($room_data['type']) || empty($room_data['price'])) {
        $error_message = "Пожалуйста, заполните все обязательные поля!";
    } else {
        if (isset($_POST['room_id']) && !empty($_POST['room_id'])) {
            // Редактирование существующего номера
            if (updateRoom($db, $_POST['room_id'], $room_data)) {
                $success_message = "Номер успешно обновлен!";
            } else {
                $error_message = "Ошибка при обновлении номера!";
            }
        } else {
            // Добавление нового номера
            if (createRoom($db, $room_data)) {
                $success_message = "Номер успешно добавлен!";
                $_POST = []; // Очищаем форму
            } else {
                $error_message = "Ошибка при добавлении номера!";
            }
        }
    }
}

// Получаем список всех номеров
$rooms = getAllRooms($db);

// Если редактируем номер, получаем его данные
$editing_room = null;
if (isset($_GET['edit']) && !empty($_GET['edit'])) {
    $editing_room = getRoomById($db, $_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление номерами</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .rooms-grid-admin {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .room-card-admin {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid #c19a6b;
        }
        
        .room-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .status-available {
            background: #d4edda;
            color: #155724;
        }
        
        .status-unavailable {
            background: #f8d7da;
            color: #721c24;
        }
        
        .room-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-edit {
            background: #17a2b8;
        }
        
        .btn-delete {
            background: #dc3545;
        }
        
        .btn-toggle {
            background: #ffc107;
            color: #212529;
        }
    </style>
</head>
<body class="admin">
    <div class="header">
        <div class="container">
            <h1>Управление номерами</h1>
            <nav>
                <a href="dashboard.php">Дашборд</a>
                <a href="bookings.php">Управление бронированиями</a>
                <a href="rooms.php">Управление номерами</a>
                <a href="logout.php">Выйти</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Форма добавления/редактирования номера -->
        <section class="form-section">
            <h2><?php echo $editing_room ? 'Редактировать номер' : 'Добавить новый номер'; ?></h2>
            <form method="post">
                <?php if ($editing_room): ?>
                    <input type="hidden" name="room_id" value="<?php echo $editing_room['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Название номера *</label>
                        <input type="text" id="name" name="name" 
                               value="<?php echo $editing_room ? $editing_room['name'] : ($_POST['name'] ?? ''); ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label for="type">Тип номера *</label>
                        <select id="type" name="type" required>
                            <option value="">Выберите тип</option>
                            <option value="standard" <?php echo ($editing_room && $editing_room['type'] == 'standard') || ($_POST['type'] ?? '') == 'standard' ? 'selected' : ''; ?>>Стандартный</option>
                            <option value="deluxe" <?php echo ($editing_room && $editing_room['type'] == 'deluxe') || ($_POST['type'] ?? '') == 'deluxe' ? 'selected' : ''; ?>>Делюкс</option>
                            <option value="luxury" <?php echo ($editing_room && $editing_room['type'] == 'luxury') || ($_POST['type'] ?? '') == 'luxury' ? 'selected' : ''; ?>>Люкс</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Цена за ночь (руб) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                               value="<?php echo $editing_room ? $editing_room['price'] : ($_POST['price'] ?? ''); ?>" 
                               required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">Вместимость (чел) *</label>
                        <input type="number" id="capacity" name="capacity" min="1" max="10"
                               value="<?php echo $editing_room ? $editing_room['capacity'] : ($_POST['capacity'] ?? 2); ?>" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Описание номера</label>
                    <textarea id="description" name="description" rows="3"><?php echo $editing_room ? $editing_room['description'] : ($_POST['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="amenities">Удобства (через запятую)</label>
                    <input type="text" id="amenities" name="amenities" 
                           value="<?php echo $editing_room ? $editing_room['amenities'] : ($_POST['amenities'] ?? ''); ?>" 
                           placeholder="Wi-Fi, TV, Кондиционер, Мини-бар">
                </div>

                <div class="form-group">
                    <label for="images">Изображение</label>
                    <input type="text" id="images" name="images" 
                           value="<?php echo $editing_room ? $editing_room['images'] : ($_POST['images'] ?? ''); ?>" 
                           placeholder="room1.jpg,room2.jpg">
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="available" value="1" 
                            <?php echo ($editing_room && $editing_room['available']) || (isset($_POST['available']) && $_POST['available']) ? 'checked' : ''; ?>>
                        Доступен для бронирования
                    </label>
                </div>

                <button type="submit" class="btn">
                    <?php echo $editing_room ? 'Обновить номер' : 'Добавить номер'; ?>
                </button>
                
                <?php if ($editing_room): ?>
                    <a href="rooms.php" class="btn btn-secondary">Отмена</a>
                <?php endif; ?>
            </form>
        </section>

        <!-- Список номеров -->
        <section>
            <h2>Список номеров</h2>
            
            <?php if (empty($rooms)): ?>
                <p>Номера не найдены.</p>
            <?php else: ?>
                <div class="rooms-grid-admin">
                    <?php foreach ($rooms as $room): ?>
                        <div class="room-card-admin">
                            <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                            <div class="room-type">
                                <strong>Тип:</strong> 
                                <?php 
                                $type_names = [
                                    'standard' => 'Стандартный',
                                    'deluxe' => 'Делюкс',
                                    'luxury' => 'Люкс'
                                ];
                                echo $type_names[$room['type']]; 
                                ?>
                                <span class="room-status status-<?php echo $room['available'] ? 'available' : 'unavailable'; ?>">
                                    <?php echo $room['available'] ? 'Доступен' : 'Не доступен'; ?>
                                </span>
                            </div>
                            <div class="room-price">
                                <strong>Цена:</strong> <?php echo $room['price']; ?> руб./ночь
                            </div>
                            <div class="room-capacity">
                                <strong>Вместимость:</strong> до <?php echo $room['capacity']; ?> гостей
                            </div>
                            <?php if (!empty($room['description'])): ?>
                                <div class="room-description">
                                    <strong>Описание:</strong> <?php echo htmlspecialchars($room['description']); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($room['amenities'])): ?>
                                <div class="room-amenities">
                                    <strong>Удобства:</strong> <?php echo htmlspecialchars($room['amenities']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="room-actions">
                                <a href="?edit=<?php echo $room['id']; ?>" class="btn btn-sm btn-edit">Редактировать</a>
                                <a href="?action=toggle&id=<?php echo $room['id']; ?>" class="btn btn-sm btn-toggle">
                                    <?php echo $room['available'] ? 'Скрыть' : 'Показать'; ?>
                                </a>
                                <a href="?action=delete&id=<?php echo $room['id']; ?>" 
                                   class="btn btn-sm btn-delete" 
                                   onclick="return confirm('Вы уверены, что хотите удалить этот номер?')">
                                    Удалить
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>