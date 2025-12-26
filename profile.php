<?php
require_once 'includes/auth.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Получение данных пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if (empty($username)) {
        $error = 'Имя пользователя обязательно';
    } else {
        try {
            // Проверка email на уникальность (если изменился)
            if ($email !== $user['email']) {
                $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $checkStmt->execute([$email, $user_id]);
                if ($checkStmt->fetch()) {
                    $error = 'Этот email уже используется другим пользователем';
                }
            }
            
            if (!$error) {
                // Обновление данных пользователя
                $updateStmt = $pdo->prepare("UPDATE users SET 
                    username = ?, 
                    email = ?, 
                    phone = ?, 
                    address = ?,
                    updated_at = NOW()
                    WHERE id = ?");
                
                $updateStmt->execute([$username, $email, $phone, $address, $user_id]);
                
                // Обновление данных в сессии
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                
                $message = 'Профиль успешно обновлен!';
                
                // Перезагружаем данные пользователя
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
            }
        } catch(PDOException $e) {
            $error = 'Ошибка при обновлении профиля: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование профиля - Мебельный салон</title>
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
                <?php if (getUserRole() == ROLE_ADMIN): ?>
                    <li><a href="admin_dashboard.php"><i class="fas fa-tools"></i> Панель администратора</a></li>
                <?php else: ?>
                    <li><a href="user_dashboard.php"><i class="fas fa-user"></i> Личный кабинет</a></li>
                <?php endif; ?>
                <li><a href="profile.php" class="active"><i class="fas fa-edit"></i> Редактировать профиль</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
            </ul>
        </nav>
    </header>

    <main class="profile-container">
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <i class="fas fa-user-circle"></i>
                <h3><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                <p><?php echo htmlspecialchars($_SESSION['email']); ?></p>
            </div>
            
            <nav class="profile-menu">
                <a href="profile.php" class="active"><i class="fas fa-user-edit"></i> Основная информация</a>
                <a href="#"><i class="fas fa-lock"></i> Сменить пароль</a>
                <a href="#"><i class="fas fa-bell"></i> Уведомления</a>
                <a href="#"><i class="fas fa-history"></i> История активности</a>
            </nav>
        </div>
        
        <div class="profile-content">
            <h2><i class="fas fa-user-edit"></i> Редактирование профиля</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="profile-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Имя пользователя:</label>
                        <input type="text" id="username" name="username" 
                               value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> Телефон:</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address"><i class="fas fa-home"></i> Адрес:</label>
                        <input type="text" id="address" name="address" 
                               value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Дата регистрации:</label>
                    <p class="static-field"><?php echo date('d.m.Y', strtotime($user['created_at'] ?? 'now')); ?></p>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    <a href="<?php echo getUserRole() == ROLE_ADMIN ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>" 
                       class="btn btn-secondary">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
            </form>
            
            <div class="profile-danger-zone">
                <h3><i class="fas fa-exclamation-triangle"></i> Опасная зона</h3>
                <p>Эти действия нельзя отменить. Будьте осторожны.</p>
                <div class="danger-actions">
                    <button class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i> Удалить аккаунт
                    </button>
                    <button class="btn btn-warning">
                        <i class="fas fa-ban"></i> Деактивировать аккаунт
                    </button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>