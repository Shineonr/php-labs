<?php
    header("Content-Type: application/json");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $density = $_POST['density'] ?? '';
        $meters = $_POST['meters'] ?? '';
        $price = 0;

    if (!empty($density) && is_numeric($density) && is_numeric($meters) && $meters > 0 && !empty($meters)) {
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=MaterialsDB;charset=utf8", "root", "", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            $sql = "SELECT `PricePerMeter` FROM `Materials` WHERE `Density` = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$density]);
            $result = $stmt->fetch();

            if ($result) {
                $price = $result['PricePerMeter'];
            }

            $totalCost = $price * $meters;

            echo json_encode([
                'query' => $sql,
                'density' => $density,
                'result' => $result,
                'price' => $price,
                'meters' => $meters,
                'totalCost' => $totalCost
            ]);
        } catch (PDOException $e) {
            echo json_encode(['error' => "Ошибка соединения с базой данных: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(['error' => "Введены некорректные данные"]);
    }
}
