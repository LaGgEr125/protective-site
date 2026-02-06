<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

// Проверка авторизации
if (!isAdminLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit();
}

try {
    $pdo = getDBConnection();
    
    // Получение статистики
    $stats = [
        'new' => 0,
        'processing' => 0,
        'completed' => 0,
        'total' => 0
    ];
    
    $query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
    $stmt = $pdo->query($query);
    $results = $stmt->fetchAll();
    
    foreach ($results as $row) {
        $stats[$row['status']] = $row['count'];
        $stats['total'] += $row['count'];
    }
    
    // Заказы за последние 7 дней
    $weekQuery = "SELECT DATE(created_at) as date, COUNT(*) as count 
                  FROM orders 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                  GROUP BY DATE(created_at)";
    $weekStmt = $pdo->query($weekQuery);
    $weekStats = $weekStmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'new' => $stats['new'],
        'processing' => $stats['processing'],
        'completed' => $stats['completed'],
        'total' => $stats['total'],
        'week_stats' => $weekStats
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка получения статистики'
    ]);
    error_log("Stats error: " . $e->getMessage());
}
?>