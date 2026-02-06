<?php
session_start();
require_once '../config.php';

if (isset($_SESSION['admin_id'])) {
    logAction($_SESSION['admin_id'], 'logout', 'Выход из системы');
}

adminLogout();
?>