<?php
// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'armorcase_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Настройки сессии
session_start();

// Настройки безопасности
define('SALT', 'armorcase_salt_2025');

// Подключение к базе данных
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Ошибка подключения к базе данных: " . $e->getMessage());
    }
}

// Функция для записи лога
function logAction($admin_id, $action, $details = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO logs (admin_id, action, details, ip_address, user_agent) 
                               VALUES (:admin_id, :action, :details, :ip, :ua)");
        $stmt->execute([
            ':admin_id' => $admin_id,
            ':action' => $action,
            ':details' => $details,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            ':ua' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
        return true;
    } catch (Exception $e) {
        error_log("Ошибка записи лога: " . $e->getMessage());
        return false;
    }
}

// Проверка авторизации
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']);
}

// Редирект если не авторизован
// function requireAdminAuth() {
//     if (!isAdminLoggedIn()) {
//         header('Location: admin-login.php');
//         exit();
//     }
// }

// Выход из системы
function adminLogout() {
    session_destroy();
    header('Location: admin-login.php');
    exit();
}

// Генерация CSRF токена
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Проверка CSRF токена
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>