<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказать чехол | ArmorCase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; }
        .form-container { max-width: 800px; margin: 0 auto; }
    </style>
</head>
<body>
    <!-- Простая навигация -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">ArmorCase</a>
            <a class="nav-link text-white" href="index.html">← Назад на сайт</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="form-container">
            <h1 class="mb-4">Заказ чехла</h1>
            
            <?php
            // Обработка формы
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                require_once 'config.php';
                
                $material = trim($_POST['material']);
                $size = trim($_POST['size']);
                $product_name = trim($_POST['product_name']);
                $customer_name = trim($_POST['customer_name']);
                $delivery_address = trim($_POST['delivery_address']);
                $phone = trim($_POST['phone']);
                
                // Проверка обязательных полей
                if (!empty($material) && !empty($size) && !empty($product_name) && 
                    !empty($customer_name) && !empty($delivery_address) && !empty($phone)) {
                    
                    try {
                        $pdo = getDBConnection();
                        $stmt = $pdo->prepare("INSERT INTO orders (material, size, product_name, customer_name, delivery_address, phone) 
                                               VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$material, $size, $product_name, $customer_name, $delivery_address, $phone]);
                        $order_id = $pdo->lastInsertId();
                        
                        echo '<div class="alert alert-success">
                                <h4>Заказ принят!</h4>
                                <p>Номер заказа: <strong>#' . $order_id . '</strong></p>
                                <p>Наш менеджер свяжется с вами в ближайшее время.</p>
                                <a href="index.html" class="btn btn-primary">На главную</a>
                              </div>';
                        exit();
                    } catch (PDOException $e) {
                        echo '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
                    }
                } else {
                    echo '<div class="alert alert-warning">Заполните все обязательные поля</div>';
                }
            }
            ?>
            
            <form method="POST" action="">
                <!-- Материал -->
                <div class="mb-3">
                    <label for="material" class="form-label">Материал *</label>
                    <select class="form-select" id="material" name="material" required>
                        <option value="">Выберите материал</option>
                        <option value="Кожа">Кожа</option>
                        <option value="Алюминий">Алюминий</option>
                        <option value="Пластик">Пластик</option>
                        <option value="Силикон">Силикон</option>
                        <option value="Ткань">Ткань</option>
                    </select>
                </div>
                
                <!-- Размер -->
                <div class="mb-3">
                    <label for="size" class="form-label">Размер (мм) *</label>
                    <input type="text" class="form-control" id="size" name="size" 
                           placeholder="Пример: 150x75x10" required>
                </div>
                
                <!-- Наименование изделия -->
                <div class="mb-3">
                    <label for="product_name" class="form-label">Устройство *</label>
                    <input type="text" class="form-control" id="product_name" name="product_name" 
                           placeholder="Пример: iPhone 15 Pro" required>
                </div>
                
                <!-- ФИО -->
                <div class="mb-3">
                    <label for="customer_name" class="form-label">ФИО *</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" 
                           placeholder="Иванов Иван Иванович" required>
                </div>
                
                <!-- Телефон -->
                <div class="mb-3">
                    <label for="phone" class="form-label">Телефон *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="+7 (999) 123-45-67" required>
                </div>
                
                <!-- Адрес доставки -->
                <div class="mb-3">
                    <label for="delivery_address" class="form-label">Адрес доставки *</label>
                    <textarea class="form-control" id="delivery_address" name="delivery_address" 
                              rows="3" placeholder="Город, улица, дом, квартира" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg w-100">Заказать</button>
            </form>
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>