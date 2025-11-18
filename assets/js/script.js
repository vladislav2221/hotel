// Функции для мобильного меню с анимациями
function initMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileNav = document.getElementById('mobileNav');
    const closeMenu = document.getElementById('closeMenu');
    
    if (!mobileMenu || !mobileNav || !closeMenu) {
        console.log('Элементы мобильного меню не найдены');
        return;
    }
    
    function openMobileMenu() {
        mobileNav.classList.add('active');
        mobileMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
        document.body.classList.add('menu-open');
        
        // Добавляем класс для анимации
        setTimeout(() => {
            mobileNav.style.display = 'flex';
        }, 10);
    }
    
    function closeMobileMenu() {
        mobileNav.classList.remove('active');
        mobileMenu.classList.remove('active');
        document.body.style.overflow = 'auto';
        document.body.classList.remove('menu-open');
        
        // Ждем завершения анимации перед скрытием
        setTimeout(() => {
            if (!mobileNav.classList.contains('active')) {
                mobileNav.style.display = 'none';
            }
        }, 500);
    }
    
    // Обработчики событий
    mobileMenu.addEventListener('click', openMobileMenu);
    closeMenu.addEventListener('click', closeMobileMenu);
    
    // Закрытие меню при клике на ссылку
    const mobileLinks = document.querySelectorAll('.mobile-nav a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            
            // Закрываем меню
            closeMobileMenu();
            
            // Плавный переход через секунду (после анимации закрытия)
            setTimeout(() => {
                if (href.startsWith('#')) {
                    // Якорная ссылка - плавная прокрутка
                    const target = document.querySelector(href);
                    if (target) {
                        const headerHeight = document.querySelector('header').offsetHeight;
                        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                } else {
                    // Обычная ссылка - переход на страницу
                    window.location.href = href;
                }
            }, 500);
        });
    });
    
    // Закрытие меню при нажатии Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
            closeMobileMenu();
        }
    });
    
    // Закрытие меню при клике вне меню
    mobileNav.addEventListener('click', function(e) {
        if (e.target === mobileNav) {
            closeMobileMenu();
        }
    });
}

// Функции для админ-панели с анимациями
function initAdminMenu() {
    const adminMobileMenu = document.getElementById('adminMobileMenu');
    const adminMobileNav = document.getElementById('adminMobileNav');
    const adminCloseMenu = document.querySelector('.admin-mobile-nav .close-menu');
    
    if (!adminMobileMenu || !adminMobileNav) {
        return;
    }
    
    function openAdminMenu() {
        adminMobileNav.classList.add('active');
        adminMobileMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
        document.body.classList.add('admin-menu-open');
        
        setTimeout(() => {
            adminMobileNav.style.display = 'flex';
        }, 10);
    }
    
    function closeAdminMenu() {
        adminMobileNav.classList.remove('active');
        adminMobileMenu.classList.remove('active');
        document.body.style.overflow = 'auto';
        document.body.classList.remove('admin-menu-open');
        
        setTimeout(() => {
            if (!adminMobileNav.classList.contains('active')) {
                adminMobileNav.style.display = 'none';
            }
        }, 500);
    }
    
    adminMobileMenu.addEventListener('click', openAdminMenu);
    
    if (adminCloseMenu) {
        adminCloseMenu.addEventListener('click', closeAdminMenu);
    }
    
    // Закрытие меню при клике на ссылку
    const adminLinks = document.querySelectorAll('.admin-mobile-nav a');
    adminLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            
            closeAdminMenu();
            
            setTimeout(() => {
                window.location.href = href;
            }, 500);
        });
    });
    
    // Закрытие по Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && adminMobileNav.classList.contains('active')) {
            closeAdminMenu();
        }
    });
    
    // Закрытие при клике вне меню
    adminMobileNav.addEventListener('click', function(e) {
        if (e.target === adminMobileNav) {
            closeAdminMenu();
        }
    });
}

// Остальные функции остаются без изменений...
function initSmoothScroll() {
    // ... существующий код ...
}

function initFormValidation() {
    // ... существующий код ...
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    console.log('Инициализация скриптов с анимациями...');
    
    initMobileMenu();
    initAdminMenu();
    initSmoothScroll();
    initFormValidation();
    
    document.body.classList.add('js-loaded');
});