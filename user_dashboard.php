<?php
require_once 'includes/auth.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Мебельный салон</title>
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
                <li><a href="index.php"><i class="fas fa-home"></i> Главная</a></li>
                <li><a href="user_dashboard.php" class="active"><i class="fas fa-user"></i> Личный кабинет</a></li>
                <li><a href="profile.php"><i class="fas fa-edit"></i> Редактировать профиль</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
            </ul>
        </nav>
    </header>

    <main class="dashboard-container">
        <div class="sidebar">
            <div class="user-info">
                <div class="avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <p><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                <p class="role-badge user-role">Пользователь</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="user_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Панель управления</a>
                <a href="profile.php"><i class="fas fa-user-edit"></i> Редактировать профиль</a>
                <a href="#"><i class="fas fa-shopping-cart"></i> Мои заказы</a>
                <a href="#"><i class="fas fa-heart"></i> Избранное</a>
                <a href="#"><i class="fas fa-history"></i> История просмотров</a>
                <a href="#"><i class="fas fa-comments"></i> Мои отзывы</a>
                <a href="#"><i class="fas fa-percentage"></i> Мои скидки</a>
            </nav>
        </div>
        
        <div class="dashboard-content">
            <div class="dashboard-header">
                <h2><i class="fas fa-tachometer-alt"></i> Панель управления</h2>
                <p>Добро пожаловать в ваш личный кабинет</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Активные заказы</h3>
                        <p class="stat-number">3</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Выполненные заказы</h3>
                        <p class="stat-number">12</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Избранные товары</h3>
                        <p class="stat-number">8</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Текущая скидка</h3>
                        <p class="stat-number">10%</p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-section">
                <h3><i class="fas fa-clock"></i> Недавние заказы</h3>
                <div class="table-responsive">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>№ Заказа</th>
                                <th>Дата</th>
                                <th>Товары</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#ORD-00123</td>
                                <td>15.10.2023</td>
                                <td>Диван "Комфорт"</td>
                                <td>45 990 ₽</td>
                                <td><span class="status status-processing">В обработке</span></td>
                                <td>
                                    <button class="btn btn-small"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-small"><i class="fas fa-times"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>#ORD-00122</td>
                                <td>10.10.2023</td>
                                <td>Стул офисный</td>
                                <td>8 500 ₽</td>
                                <td><span class="status status-delivered">Доставлен</span></td>
                                <td>
                                    <button class="btn btn-small"><i class="fas fa-eye"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="dashboard-section">
                <h3><i class="fas fa-star"></i> Рекомендуемые товары</h3>
                <div class="products-grid">
                    <div class="product-card">
                        <img src="https://via.placeholder.com/300x200" alt="Стол">
                        <h3>Обеденный стол "Семейный"</h3>
                        <p class="price">24 800 ₽</p>
                        <button class="btn"><i class="fas fa-cart-plus"></i> В корзину</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>