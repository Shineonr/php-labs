<?php

$xmlFile = 'cinema_structure.xml';
$dom = new DOMDocument();

if (!file_exists($xmlFile) || !is_readable($xmlFile)) {
    echo("Ошибка невозможно прочитать $xmlFile");
}

libxml_use_internal_errors(true); 
if (!$dom->load($xmlFile)) {
    $errors = libxml_get_errors();
    foreach ($errors as $error) {
        echo "XML ошибка: {$error->message}";
    }
    libxml_clear_errors();
    echo("Невозможно загрузить xml");
}

$xpath = new DOMXPath($dom);
$theaters = $xpath->query('//Theater');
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

<?php 
foreach ($theaters as $theater): ?>
    <?php /** @var DOMElement $theater */ ?> <!-- указываем IDE что theater это объект класса DOM, чтобы можно было применять методы -->
    <h3><?php echo $theater->getAttribute('name'); ?></h3>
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
        <?php 
        $movies = $xpath->query('Movie', $theater);
        foreach ($movies as $movie): 
            /** @var DOMElement $movie */
            $code = $xpath->query('Code', $movie)->item(0)->nodeValue;
            $title = $xpath->query('Title', $movie)->item(0)->nodeValue;
            $year = $xpath->query('ReleaseYear', $movie)->item(0)->nodeValue;
            
            $genres = '';
            foreach ($xpath->query('Genre/Name', $movie) as $genre) {
                $genres .= $genre->nodeValue . '<br>';
            }
            
            $directors = '';
            foreach ($xpath->query('Director/FullName', $movie) as $director) {
                $directors .= $director->nodeValue . '<br>';
            }
            
            $screenwriters = '';
            foreach ($xpath->query('Screenwriter/FullName', $movie) as $writer) {
                $screenwriters .= $writer->nodeValue . '<br>';
            }
            
            $actors = '';
            foreach ($xpath->query('Actor/FullName', $movie) as $actor) {
                $actors .= $actor->nodeValue . '<br>';
            }
            
            $sessions = '';
            foreach ($xpath->query('Rental/Session/Time', $movie) as $session) {
                $sessions .= $session->nodeValue . '<br>';
            }
            
            $rentalPeriod = '';
            $startDate = $xpath->query('Rental/RentalPeriod/StartDate', $movie)->item(0);
            $endDate = $xpath->query('Rental/RentalPeriod/EndDate', $movie)->item(0);
            if ($startDate && $endDate) {
                $rentalPeriod = htmlspecialchars($startDate->nodeValue) . " по " . htmlspecialchars($endDate->nodeValue);
            } else {
                $rentalPeriod = "Период проката отсутствует";
            }
            
            $halls = '';
            foreach ($xpath->query('Rental/Hall/Number', $movie) as $hall) {
                $halls .= $hall->nodeValue . '<br>';
            }
        ?>
            <tr data-code="<?php echo htmlspecialchars($code); ?>">
                <td><?php echo htmlspecialchars($code); ?></td>
  
                <td contenteditable="false" class="editable" data-field="Title"><?php echo htmlspecialchars($title); ?></td>
                <td contenteditable="false" class="editable" data-field="ReleaseYear"><?php echo htmlspecialchars($year); ?></td>

                <td contenteditable="false" class="editable" data-field="Genre">
                    <?php echo $genres; ?>
                </td>


                <td contenteditable="false" class="editable" data-field="Director">
                    <?php echo $directors; ?>
                </td>


                <td contenteditable="false" class="editable" data-field="Screenwriter">
                    <?php echo $screenwriters; ?>
                </td>


                <td contenteditable="false" class="editable" data-field="Actor">
                    <?php echo $actors; ?>
                </td>


                <td contenteditable="false" class="editable" data-field="Session">
                    <?php echo $sessions; ?>
                </td>


                <td contenteditable="false" class="editable" data-field="RentalPeriod">
                    <?php echo $rentalPeriod; ?>
                </td>


                <td contenteditable="false" class="editable" data-field="Hall">
                    <?php echo $halls; ?>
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
        <?php 
        $theaters = $xpath->query('//Theater');
        foreach ($theaters as $theater): ?>
            <?php /** @var DOMElement $theater */ ?>
            <option value="<?= htmlspecialchars($theater->getAttribute('name')) ?>">
                <?= htmlspecialchars($theater->getAttribute('name')) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Добавить</button>
</form>

</body>
</html>