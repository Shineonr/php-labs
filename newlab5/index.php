<?php
$xmlFile = 'cinema_structure.xml';

if (!file_exists($xmlFile)) {
    echo("Ошибка: Файл $xmlFile не найден.");
}

if (!is_readable($xmlFile)) {
    echo("Ошибка: Файл $xmlFile недоступен для чтения.");
}
$xml = simplexml_load_file($xmlFile);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление кинотеатрами</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>

<h2 class="filmlist">Список фильмов</h2>

<?php foreach ($xml->Theater as $theater): ?>
    <h3><?php echo $theater['name']; ?></h3>
    <table>
        <tr>
            <th>Код</th>
            <th>Название</th>
            <th>Год</th>
            <th>Жанры</th>
            <th>Режиссеры</th>
            <th>Сценаристы</th>
            <th>Актеры</th>
            <th>Сеансы</th>
            <th>Период проката</th>
            <th>Залы</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($theater->Movie as $movie): ?>
            <tr data-code="<?php echo $movie->Code; ?>">
                <td><?php echo $movie->Code; ?></td>
                
                <td contenteditable="false" class="editable" data-field="Title"><?php echo $movie->Title; ?></td>
                <td contenteditable="false" class="editable" data-field="ReleaseYear"><?php echo $movie->ReleaseYear; ?></td>

                <td contenteditable="false" class="editable" data-field="Genre">
                    <?php foreach ($movie->Genre as $genre) echo $genre->Name . '<br>'; ?>
                </td>

                <td contenteditable="false" class="editable" data-field="Director">
                    <?php foreach ($movie->Director as $director) echo $director->FullName . '<br>'; ?>
                </td>

                <td contenteditable="false" class="editable" data-field="Screenwriter">
                    <?php foreach ($movie->Screenwriter as $writer) echo $writer->FullName . '<br>'; ?>
                </td>

                <td contenteditable="false" class="editable" data-field="Actor">
                    <?php foreach ($movie->Actor as $actor) echo $actor->FullName . '<br>'; ?>
                </td>

                <td contenteditable="false" class="editable" data-field="Session">
                    <?php foreach ($movie->Rental->Session as $session) echo '' . $session->Time . '<br>'; ?>
                </td>

                <td contenteditable="false" class="editable" data-field="RentalPeriod">
                    <?php
                    if (isset($movie->Rental->RentalPeriod)) {
                        $startDate = $movie->Rental->RentalPeriod->StartDate;
                        $endDate = $movie->Rental->RentalPeriod->EndDate;
                        echo "<p>" . htmlspecialchars($startDate) . " по " . htmlspecialchars($endDate) . "</p>";
                    } else {
                        echo "<p>Период проката отсутствует</p>";
                    }
                    ?>
                </td>

                <td contenteditable="false" class="editable" data-field="Hall">
                    <?php foreach ($movie->Rental->Hall as $hall) echo '' . $hall->Number . '<br>'; ?>
                </td>

                <td>
                    <button class="edit-btn">Изменить</button>
                    <button class="save-btn" style="display: none;">Сохранить</button>
                    <button class="delete-btn">Удалить</button>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endforeach; ?>

<h2>Добавить новый фильм</h2>
<form id="addMovieForm">
    <input type="text" name="title" placeholder="Название фильма" required>
    <input type="text" name="code" placeholder="Код фильма" required>
    <input type="text" name="year" placeholder="Год выпуска" required>
    <select name="theater">
        <?php foreach ($xml->Theater as $theater): ?>
            <option value="<?= $theater['name'] ?>"><?= $theater['name'] ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Добавить</button>
</form>


</body>
</html>
