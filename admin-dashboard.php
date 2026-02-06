<?php
require_once 'config.php';
// session_start();

// Простейшая проверка авторизации
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] != 52) {
    header('Location: admin-login.php');
    exit();
}

// Подключение к БД
try {
    $pdo = getDBConnection();
    
    // Получаем все заказы
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Ошибка получения заказов: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - Заказы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .order-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .status-new { background-color: #e3f2fd; border-left: 4px solid #2196f3; }
        .status-processing { background-color: #fff3cd; border-left: 4px solid #ffc107; }
        .status-completed { background-color: #d4edda; border-left: 4px solid #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Заголовок -->
        <div class="header">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fa-solid fa-boxes-stacked"></i> Управление заказами</h3>
                <a href="admin-logout.php" class="btn btn-danger btn-sm">Выход</a>
            </div>
            <p class="mb-0">Всего заказов: <?php echo count($orders); ?></p>
        </div>

        <!-- Кнопки действий -->
        <div class="mb-3">
            <a href="index.html" class="btn btn-secondary">На сайт</a>
            <a href="admin-dashboard.php" class="btn btn-primary">Обновить</a>
        </div>

        <!-- Список заказов -->
        <?php if (empty($orders)): ?>
            <div class="alert alert-info">Нет заказов</div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <?php 
                $status_class = 'status-' . $order['status'];
                $status_text = [
                    'new' => 'Новый',
                    'processing' => 'В работе',
                    'completed' => 'Выполнен'
                ][$order['status']] ?? $order['status'];
                ?>
                
                <div class="order-card <?php echo $status_class; ?>">
                    <div class="row">
                        <div class="col-md-8">
                            <h6>Заказ #<?php echo $order['id']; ?></h6>
                            <p class="mb-1"><strong>Клиент:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                            <p class="mb-1"><strong>Телефон:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                            <p class="mb-1"><strong>Устройство:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>
                            <p class="mb-1"><strong>Материал:</strong> <?php echo htmlspecialchars($order['material']); ?></p>
                            <p class="mb-1"><strong>Размер:</strong> <?php echo htmlspecialchars($order['size']); ?></p>
                            <small class="text-muted">
                                <?php echo date('d.m.Y H:i', strtotime($order['order_date'])); ?>
                            </small>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-secondary"><?php echo $status_text; ?></span>
                            <div class="mt-2">
                                <a href="#" class="btn btn-sm btn-info">Просмотр</a>
                                <form method="POST" action="api/update-order.php" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button type="submit" name="status" value="processing" class="btn btn-sm btn-warning">В работу</button>
                                    <button type="submit" name="status" value="completed" class="btn btn-sm btn-success">Выполнить</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small><strong>Адрес:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Простой скрипт для Font Awesome -->
    <script>
        // Если нет Font Awesome, добавляем иконки через CSS
        if (!document.querySelector('link[href*="font-awesome"]')) {
            const style = document.createElement('style');
            style.textContent = `
                .fa-solid::before { font-family: Arial; }
                .fa-boxes-stacked::before { content: "📦 "; }
            `;
            document.head.appendChild(style);
        }
    </script>
</body>
</html>