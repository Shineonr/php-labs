<?php
    $GLOBALS['db_error'] = null;

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=TentDB;charset=utf8", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (PDOException $e) {
        $GLOBALS['db_error'] = "Ошибка при работе с БД: " . $e->getMessage();
    }
?>