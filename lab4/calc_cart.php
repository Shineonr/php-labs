<?php
require_once __DIR__ . '/init_db.php';
header("Content-Type: application/json; charset=UTF-8"); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartState = json_decode($_POST['data'], true); 
    $totalCost = 0;
    $cartHtml = "";
    $error = null;

    foreach ($cartState as $id => $quantity) {
        $stmt = $pdo->prepare("SELECT `ID`, `Model`, `Price`, `Quantity` FROM `Tents` WHERE `ID` = ?");
        $stmt->execute([$id]);
        $tent = $stmt->fetch();

        if ($tent) {
            if ($quantity > $tent['Quantity']) {
                $error = "Указанное количество товара '{$tent['Model']}' отсутствует на складе.";
                break; 
            }
            if($quantity<0){
                $error = "Введено отрицательное количество палаток типа '{$tent['Model']}'";
                break;
            }
            $itemTotal = $tent['Price'] * $quantity; 
            $totalCost += $itemTotal;

            $cartHtml .= "
                <div class='cart-item'>
                    <span class='cart-item-name'>{$tent['Model']}</span>
                    <input type='number' class='cart-item-quantity' data-id='{$tent['ID']}' value='{$quantity}' min='1'>
                    <span class='cart-item-price'>{$itemTotal} ₽</span>
                </div>
            ";
        }
    }

    if ($error) {
        echo json_encode(['error' => $error, 'cartHtml' => null]);
    } else {
        $cartHtml .= "<p>Итого: <span id='total-price'>{$totalCost}</span> ₽</p>";
        echo json_encode(['error' => null, 'cartHtml' => $cartHtml]);
    }
}
?>