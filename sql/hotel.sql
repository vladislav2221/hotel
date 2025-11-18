CREATE DATABASE hotel;
USE hotel;

-- Таблица номеров
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('standard', 'deluxe', 'luxury') NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    capacity INT NOT NULL,
    amenities TEXT,
    images TEXT,
    available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица бронирований
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT,
    guest_name VARCHAR(100) NOT NULL,
    guest_email VARCHAR(100) NOT NULL,
    guest_phone VARCHAR(20) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    adults INT NOT NULL,
    children INT DEFAULT 0,
    special_requests TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Таблица администраторов
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Вставка тестовых данных
INSERT INTO rooms (name, type, description, price, capacity, amenities, images) VALUES
('Стандарт с видом на город', 'standard', 'Уютный номер с современным дизайном и видом на город', 4500.00, 2, 'Wi-Fi, TV, Кондиционер, Мини-бар', 'room1'),
('Делюкс с балконом', 'deluxe', 'Просторный номер с балконом и зоной для отдыха', 7200.00, 3, 'Wi-Fi, TV, Кондиционер, Мини-бар, Балкон, Сейф', 'room2'),
('Люкс Премиум', 'luxury', 'Роскошный двухкомнатный номер с гостиной зоной', 12000.00, 4, 'Wi-Fi, TV, Кондиционер, Мини-бар, Гидромассажная ванна, Сейф, Отдельная гостиная', 'room3');

INSERT INTO admins (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@elegance-hotel.ru');
-- Пароль: password