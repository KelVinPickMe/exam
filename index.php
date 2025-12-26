<?php
require_once 'includes/auth.php';
$currentRole = getUserRole();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мебельный салон "Элегант"</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <h1><i class="fas fa-couch"></i> Мебельный салон "Элегант"</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Главная</a></li>
                <li><a href="#catalog"><i class="fas fa-th-large"></i> Каталог</a></li>
                <li><a href="#about"><i class="fas fa-info-circle"></i> О нас</a></li>
                <li><a href="#contact"><i class="fas fa-phone"></i> Контакты</a></li>
                
                <?php if (!isLoggedIn()): ?>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Вход</a></li>
                    <li><a href="register.php"><i class="fas fa-user-plus"></i> Регистрация</a></li>
                <?php else: ?>
                    <?php if ($currentRole == ROLE_ADMIN): ?>
                        <li><a href="admin_dashboard.php"><i class="fas fa-tools"></i> Панель администратора</a></li>
                    <?php else: ?>
                        <li><a href="user_dashboard.php"><i class="fas fa-user"></i> Личный кабинет</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h2>Создайте свой уют</h2>
                <p>Эксклюзивная мебель от ведущих производителей</p>
                <a href="#catalog" class="btn">Смотреть каталог</a>
            </div>
        </section>

        <section id="catalog" class="catalog-preview">
            <h2><i class="fas fa-star"></i> Популярные товары</h2>
            <div class="products-grid">
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200" alt="Диван">
                    <h3>Угловой диван "Комфорт"</h3>
                    <p class="price">45 990 ₽</p>
                    <button class="btn"><i class="fas fa-eye"></i> Подробнее</button>
                </div>
                
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200" alt="Кровать">
                    <h3>Кровать "Императорская"</h3>
                    <p class="price">67 500 ₽</p>
                    <button class="btn"><i class="fas fa-eye"></i> Подробнее</button>
                </div>
                
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x200" alt="Шкаф">
                    <h3>Шкаф-купе "Гармония"</h3>
                    <p class="price">32 800 ₽</p>
                    <button class="btn"><i class="fas fa-eye"></i> Подробнее</button>
                </div>
            </div>
        </section>

        <?php if (!isLoggedIn()): ?>
        <section class="register-cta">
            <h2>Станьте нашим клиентом!</h2>
            <p>Зарегистрируйтесь и получите:</p>
            <ul>
                <li><i class="fas fa-check"></i> Скидку 10% на первый заказ</li>
                <li><i class="fas fa-check"></i> Доступ к эксклюзивным коллекциям</li>
                <li><i class="fas fa-check"></i> Персонального менеджера</li>
                <li><i class="fas fa-check"></i> Уведомления о распродажах</li>
            </ul>
            <a href="register.php" class="btn btn-large">Зарегистрироваться</a>
        </section>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Мебельный салон "Элегант". Все права защищены.</p>
        <p>Телефон: +7 (999) 123-45-67 | Email: info@elegant-furniture.ru</p>
    </footer>
</body>
</html>