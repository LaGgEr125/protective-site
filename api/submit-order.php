<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit();
}

// Получение данных из формы
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    $data = $_POST;
}

// Валидация обязательных полей
$required_fields = ['material', 'size', 'deviceName', 'fullName', 'phone', 'email', 'deliveryAddress'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Поле '$field' обязательно для заполнения"]);
        exit();
    }
}

// Валидация email
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Неверный формат email']);
    exit();
}

// Валидация телефона (упрощенная)
$phone = preg_replace('/\D/', '', $data['phone']);
if (strlen($phone) < 10) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Неверный формат телефона']);
    exit();
}

try {
    $pdo = getDBConnection();
    
    // Генерация номера заказа
    $order_number = 'AC-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Подготовка данных
    $additional_features = isset($data['additionalFeatures']) 
        ? (is_array($data['additionalFeatures']) ? implode(', ', $data['additionalFeatures']) : $data['additionalFeatures'])
        : null;
    
    // Вставка заказа в базу данных
    $stmt = $pdo->prepare("INSERT INTO orders (
        order_number, material, size, device_name, color, 
        additional_features, quantity, additional_info, full_name,
        phone, email, delivery_address, delivery_type, urgent
    ) VALUES (
        :order_number, :material, :size, :device_name, :color,
        :additional_features, :quantity, :additional_info, :full_name,
        :phone, :email, :delivery_address, :delivery_type, :urgent
    )");
    
    $stmt->execute([
        ':order_number' => $order_number,
        ':material' => $data['material'],
        ':size' => $data['size'],
        ':device_name' => $data['deviceName'],
        ':color' => $data['color'] ?? null,
        ':additional_features' => $additional_features,
        ':quantity' => intval($data['quantity'] ?? 1),
        ':additional_info' => $data['additionalInfo'] ?? null,
        ':full_name' => $data['fullName'],
        ':phone' => $data['phone'],
        ':email' => $data['email'],
        ':delivery_address' => $data['deliveryAddress'],
        ':delivery_type' => $data['deliveryType'] ?? 'courier',
        ':urgent' => isset($data['urgent']) && $data['urgent'] === 'yes' ? 1 : 0
    ]);
    
    $order_id = $pdo->lastInsertId();
    
    // Отправка email уведомления (опционально)
    sendEmailNotification($order_number, $data);
    
    // Ответ об успехе
    echo json_encode([
        'success' => true,
        'message' => 'Заказ успешно создан',
        'order_number' => $order_number,
        'order_id' => $order_id
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при сохранении заказа: ' . $e->getMessage()
    ]);
    error_log("Order submission error: " . $e->getMessage());
}

// Функция отправки email уведомления
function sendEmailNotification($order_number, $data) {
    $to = $data['email'];
    $subject = "Новый заказ #$order_number - ArmorCase";
    
    $message = "Уважаемый(ая) " . $data['fullName'] . ",\n\n";
    $message .= "Ваш заказ #$order_number успешно создан!\n\n";
    $message .= "Детали заказа:\n";
    $message .= "------------------------\n";
    $message .= "Материал: " . $data['material'] . "\n";
    $message .= "Устройство: " . $data['deviceName'] . "\n";
    $message .= "Размер: " . $data['size'] . "\n";
    $message .= "Количество: " . ($data['quantity'] ?? 1) . "\n";
    $message .= "Адрес доставки: " . $data['deliveryAddress'] . "\n\n";
    $message .= "Мы свяжемся с вами в ближайшее время для уточнения деталей.\n\n";
    $message .= "С уважением,\nКоманда ArmorCase";
    
    $headers = "From: no-reply@armorcase.ru\r\n";
    $headers .= "Reply-To: info@armorcase.ru\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    
    @mail($to, $subject, $message, $headers);
}
?>