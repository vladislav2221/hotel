<?php
include_once 'includes/config.php';
include_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$rooms = getRooms($db);
?>

<?php include_once 'includes/header.php'; ?>

<!-- Герой-секция -->
<section class="hero" id="home">
    <div class="container hero-content">
        <h1>Добро пожаловать в гостиницу "Элеганс"</h1>
        <p>Роскошный отдых в самом сердце города с безупречным сервисом и комфортом</p>
        <a href="/booking.php" class="btn">Забронировать номер</a>
    </div>
</section>

<!-- О гостинице -->
<section class="about" id="about">
    <div class="container">
        <h2>О нашей гостинице</h2>
        <div class="about-content">
            <div class="about-text">
                <p>Гостиница "Элеганс" расположена в историческом центре города, в нескольких минутах ходьбы от главных достопримечательностей, театров, музеев и ресторанов.</p>
                <p>Мы предлагаем нашим гостям неповторимую атмосферу уюта и роскоши, сочетающую современный дизайн с классическими элементами.</p>
                <a href="#contact" class="btn">Узнать больше</a>
            </div>
            <div class="about-image">
                <img src="/assets/images/photo-1551882547-ff40c63fe5fa" alt="Интерьер гостиницы">
            </div>
        </div>
    </div>
</section>

<!-- Номера -->
<section class="rooms" id="rooms">
    <div class="container">
        <h2>Наши номера</h2>
        <div class="rooms-grid">
            <?php foreach ($rooms as $room): ?>
            <div class="room-card">
                <div class="room-image">
                    <img src="/assets/images/<?php echo $room['images'];?>" alt="<?php echo $room['name']; ?>">
                </div>
                <div class="room-info">
                    <h3><?php echo $room['name']; ?></h3>
                    <p><?php echo $room['description']; ?></p>
                    <div class="room-price">от <?php echo $room['price']; ?> руб./ночь</div>
                    <div class="room-capacity">Вместимость: до <?php echo $room['capacity']; ?> гостей</div>
                    <a href="/booking.php?room_id=<?php echo $room['id']; ?>" class="btn">Забронировать</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Услуги -->
<section class="services" id="services">
    <div class="container">
        <h2>Наши услуги</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🍽️</div>
                <h3>Ресторан</h3>
                <p>Изысканная кухня от нашего шеф-повара в уютной атмосфере</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🏊</div>
                <h3>Бассейн</h3>
                <p>Крытый бассейн с подогревом и зоной отдыха</p>
            </div>
            <div class="service-card">
                <div class="service-icon">💆</div>
                <h3>Спа-центр</h3>
                <p>Расслабляющие процедуры для тела и души</p>
            </div>
        </div>
    </div>
</section>

<!-- Контакты -->
<section class="contact" id="contact">
    <div class="container">
        <h2>Контакты</h2>
        <div class="contact-content">
            <div class="contact-info">
                <h3>Свяжитесь с нами</h3>
                <div class="contact-details">
                    <p>📍 ул. Центральная, 123, г. Москва</p>
                    <p>📞 +7 (495) 123-45-67</p>
                    <p>✉️ info@elegance-hotel.ru</p>
                </div>
            </div>
            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2245.372789949386!2d37.61729931593067!3d55.75582628055315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54a50b315e573%3A0xa886bf5a3d9b2e68!2z0JzQvtGB0LrQstCw!5e0!3m2!1sru!2sru!4v1619795672533!5m2!1sru!2sru" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>