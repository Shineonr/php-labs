<?php
    require_once __DIR__ . '/init_db.php';

    if (isset($GLOBALS['db_error'])) {
        $error_message = $GLOBALS['db_error'];
    } else {
        $result = $pdo->query("SELECT * FROM Tents");
        $tents = $result->fetchAll();
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Магазин палаток</h1>
    </header>
    
    <main>
        <?php if (isset($error_message)): ?>
            <div class="error_mes">
                <?= $error_message ?>
            </div>
        <?php else: ?>
            <section id="products">
                <h2>Список товаров</h2>
                <form id="product-form" method="POST">
                    <div id="product-list">
                        <?php foreach ($tents as $index => $tent): ?>
                            <div class="product-card">
                                <div class="product-info">
                                    <h3 class="product-name"><?= $tent['Model']; ?></h3>
                                    <p class="product-brand">Бренд: <span><?= $tent['Brand']; ?></span></p>
                                    <p class="product-type">Тип: <span><?= $tent['Type']; ?></span></p>
                                    <p class="product-price">Цена: <span><?= number_format($tent['Price'], 0, '.', ' ') ?> ₽</span></p>
                                    <p class="product-description"><?= $tent['Description']; ?></p>
                                    <p class="product-stock">Количество на складе: <span><?= $tent['Quantity']; ?> шт.</span></p>
                                    <label>
                                    Выбрать
                                        <input type="checkbox" name="selected_items[]" value="<?= $index+1; ?>" class="product-checkbox">
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </form>
            </section>
            
            <section id="cart">
                <h2>Корзина</h2>
                <div id="cart-items">
                    <p>Корзина пуста</p>
                </div>
                <div id="cart-error" style="color: red; display: none;"></div>
            </section>
        <?php endif; ?>
    </main>
    
    <script src="scripts.js" defer></script>
</body>
</html>