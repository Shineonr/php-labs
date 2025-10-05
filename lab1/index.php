<?php

    $connectRes = "";
    $newsContent = "";
    $companyNewsTitle = "";
    $username = ""; 
    $dbname = "";   

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"] ?? "";
        $dbname = $_POST["dbname"] ?? "";

        if (!empty($username) && !empty($dbname)) {
            $conn = connectDB($username, $dbname);
            
            if (is_string($conn)) { 
                $connectRes = $conn; 
            } else {
                $connectRes = "Успешное подключение!";
                
                if (!empty($_POST["news_id"])) {
                    $newsContent = getNewsById($conn, $_POST["news_id"]);
                }

                if (!empty($_POST["company_name"])) {
                    $companyNewsTitle = getNewsByCompany($conn, $_POST["company_name"]);
                }
            }
        } else {
            $connectRes = "Ошибка: заполните оба поля!";
        }
    }

    function connectDB($username, $dbname) {
        $servername = "localhost";
        $password = "";
        try {
            $conn = new mysqli($servername, $username, $password, $dbname);
            
            if ($conn->connect_error) {
                throw new Exception("Ошибка подключения: " . $conn->connect_error);
            }
            
            return $conn; 
        } catch (Exception $e) {
            return "Ошибка: " . $e->getMessage();
        }
    }

    function getNewsById($conn, $newsId) {
        $sql = "SELECT Content, Picture FROM News WHERE ID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $newsId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stmt->close();
            return "
            <div class='news-text'>
                " . $row['Content']. "
            </div>
            <div class='news-image'>
                Иллюстрация: <img src='" . $row['Picture'] . "' alt='Иллюстрация'>
            </div>
            ";
        } else {
            $stmt->close();
            return "Новость не найдена.";
        }
    }

    function getNewsByCompany($conn, $companyName) {
        $sql = "SELECT Title FROM News WHERE Content LIKE ?";
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $companyName . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $titles = [];
        while ($row = $result->fetch_assoc()) {
            $titles[] = $row['Title'];
        }
        
        $stmt->close();
        
        return !empty($titles) ? "Названия новостей: " . implode(", ", $titles) : "Новостей не найдено для компании " . $companyName;
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="form-container">
            <form class="form" method="post">
                <input type="text" name="username" placeholder="Имя пользователя" required>
                <input type="text" name="dbname" placeholder="Имя базы данных" required>
                <button type="submit">Подключить</button>
                
            </form>
            <div class="result">
                <p><?=$connectRes?></p>
            </div>
        </div>
        <?php if ($connectRes === "Успешное подключение!") : ?>
                <div class="news-form-container">
                    <div class="news-form">
                        <form class="form" method="post">
                            <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
                            <input type="hidden" name="dbname" value="<?php echo htmlspecialchars($dbname); ?>">
                            <input type="number" name="news_id" placeholder="ID новости" required min="1" max="10">
                            <button type="submit">Получить новость</button>
                        </form>
                        <div class="news-content">
                            <p><?=$newsContent?></p>
                        </div>
                    </div>
                    <div class="company-news-form">
                        <form class="form" method="post">
                            <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
                            <input type="hidden" name="dbname" value="<?php echo htmlspecialchars($dbname); ?>">
                            <label for="company_name">Выберите компанию:</label>
                            <select name="company_name" id="company_name" required>
                                <option value="Google">Google</option>
                                <option value="Oracle">Oracle</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Ростелеком">Ростелеком</option>
                                <option value="NASA">NASA</option>
                                <option value="BrainChip">BrainChip</option>
                            </select>

                            <button type="submit">Поиск новостей</button>
                        </form>
                        <div class="company-news-title">
                            
                            <p><?=$companyNewsTitle?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
    </body>
</html>
