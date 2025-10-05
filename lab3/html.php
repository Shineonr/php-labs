
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        
    </head>
    <body>
        <div class="form-container">
            <form method="post" class="main-form">
                <div class="select-row">
                    <label for="material_type">Вид укрывного материала</label>
                    <select name="material_type" id="material_type">
                        <option value="">Выберите материал</option>
                        <option value="polypropylene">Нетканое полипропиленовое волокно</option>
                        <option value="polyethylene">Полиэтиленовая пленка</option>
                        <option value="polycarbonate">Сотовый поликарбонат</option>
                    </select>
                    <label for="density">Плотность/толщина</label>
                    <select name="density" id="density">
                        <option value="">Сначала выберите материал</option>
                    </select>
                    <label for="meters">Введите количество метров:</label>
                    <input type="number" name="meters" id="meters" placeholder="Количество (в метрах)" pattern="[0-9]{10}">
                </div>
                <input type="text" class="final_input" id="material_cost" placeholder="Стоимость материала" readonly>
            
            </form>
        </div>
        
        <script src="my_script.js" defer></script>
    </body>
</html>