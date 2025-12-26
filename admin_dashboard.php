<?php
require_once 'includes/auth.php';
redirectIfNotAdmin();

// Статистика (примерные данные)
$total_users = 150;
$total_orders = 45;
$total_products = 28;
$revenue = 1250000;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - Мебельный салон</title>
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
                <li><a href="admin_dashboard.php" class="active"><i class="fas fa-tools"></i> Панель администратора</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
            </ul>
        </nav>
    </header>

    <main class="dashboard-container admin-dashboard">
        <div class="sidebar">
            <div class="user-info">
                <div class="avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <p><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                <p class="role-badge admin-role">Администратор</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Панель управления</a>
                <a href="#"><i class="fas fa-users"></i> Управление пользователями</a>
                <a href="#"><i class="fas fa-boxes"></i> Товары</a>
                <a href="#"><i class="fas fa-shopping-cart"></i> Заказы</a>
                <a href="#"><i class="fas fa-chart-bar"></i> Статистика</a>
                <a href="#"><i class="fas fa-cog"></i> Настройки</a>
                <a href="#"><i class="fas fa-tags"></i> Категории</a>
                <a href="#"><i class="fas fa-comments"></i> Отзывы</a>
                <a href="#"><i class="fas fa-file-invoice"></i> Отчеты</a>
            </nav>
        </div>
        
        <div class="dashboard-content">
            <div class="dashboard-header">
                <h2><i class="fas fa-tachometer-alt"></i> Панель администратора</h2>
                <p>Управление мебельным салоном</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card admin-stat">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Пользователи</h3>
                        <p class="stat-number"><?php echo $total_users; ?></p>
                        <p class="stat-change">+5 за месяц</p>
                    </div>
                </div>
                
                <div class="stat-card admin-stat">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Заказы</h3>
                        <p class="stat-number"><?php echo $total_orders; ?></p>
                        <p class="stat-change">+12 за неделю</p>
                    </div>
                </div>
                
                <div class="stat-card admin-stat">
                    <div class="stat-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Товары</h3>
                        <p class="stat-number"><?php echo $total_products; ?></p>
                        <p class="stat-change">В наличии</p>
                    </div>
                </div>
                
                <div class="stat-card admin-stat">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Выручка</h3>
                        <p class="stat-number"><?php echo number_format($revenue, 0, ',', ' '); ?> ₽</p>
                        <p class="stat-change">За текущий месяц</p>
                    </div>
                </div>
            </div>
            
            <div class="admin-actions">
                <a href="#" class="action-card">
                    <i class="fas fa-user-plus"></i>
                    <span>Добавить пользователя</span>
                </a>
                <a href="#" class="action-card">
                    <i class="fas fa-plus-square"></i>
                    <span>Добавить товар</span>
                </a>
                <a href="#" class="action-card">
                    <i class="fas fa-chart-line"></i>
                    <span>Посмотреть отчет</span>
                </a>
                <a href="#" class="action-card">
                    <i class="fas fa-cog"></i>
                    <span>Настройки системы</span>
                </a>
            </div>
            
            <div class="dashboard-section">
                <h3><i class="fas fa-exclamation-circle"></i> Последние действия</h3>
                <div class="activity-feed">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="activity-content">
                            <p>Новый заказ #ORD-00124 от Иванов Иван</p>
                            <span class="activity-time">10 минут назад</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="activity-content">
                            <p>Зарегистрирован новый пользователь: Петрова Мария</p>
                            <span class="activity-time">1 час назад</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="activity-content">
                            <p>Добавлен новый товар: Кресло "Премиум"</p>
                            <span class="activity-time">3 часа назад</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-section">
                <h3><i class="fas fa-chart-bar"></i> Быстрая статистика</h3>
                <div class="quick-stats">
                    <div class="quick-stat">
                        <h4>Популярные категории</h4>
                        <ul>
                            <li>Диваны <span class="stat-bar" style="width: 80%">80%</span></li>
                            <li>Кровати <span class="stat-bar" style="width: 60%">60%</span></li>
                            <li>Шкафы <span class="stat-bar" style="width: 45%">45%</span></li>
                        </ul>
                    </div>
                    <div class="quick-stat">
                        <h4>Статусы заказов</h4>
                        <ul>
                            <li>Новые <span class="badge">5</span></li>
                            <li>В обработке <span class="badge">8</span></li>
                            <li>Доставляются <span class="badge">3</span></li>
                            <li>Завершены <span class="badge">29</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>