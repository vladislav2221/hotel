<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостиница "Элеганс" - роскошный отдых в центре города</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/script.js"></script>
</head>
<body>
    <!-- Шапка -->
    <header>
        <div class="container header-container">
            <div class="logo">Элеганс</div>
            
            <!-- Десктопное меню -->
            <nav class="desktop-nav">
                <ul>
                    <li><a href="/#home">Главная</a></li>
                    <li><a href="/#about">О нас</a></li>
                    <li><a href="/#rooms">Номера</a></li>
                    <li><a href="/#services">Услуги</a></li>
                    <li><a href="/#contact">Контакты</a></li>
                    <li><a href="/booking.php" class="btn">Забронировать</a></li>
                    <li><a href="/admin/index.php" class="btn-admin">Админка</a></li>
                </ul>
            </nav>
            <!-- Анимированное бургер-меню для мобильных -->
            <button class="mobile-menu" id="mobileMenu" aria-label="Открыть меню">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <!-- Мобильное меню с анимацией -->
            <div class="mobile-nav" id="mobileNav">
                <button class="close-menu" id="closeMenu" aria-label="Закрыть меню">×</button>
                <ul>
                    <li><a href="/#home">Главная</a></li>
                    <li><a href="/#about">О нас</a></li>
                    <li><a href="/#rooms">Номера</a></li>
                    <li><a href="/#services">Услуги</a></li>
                    <li><a href="/#contact">Контакты</a></li>
                    <li><a href="/booking.php" class="btn">Забронировать</a></li>
                    <li><a href="/admin/index.php" class="btn-admin">Админка</a></li>
                </ul>
            </div>
        </div>
    </header>
    <main>