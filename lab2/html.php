<?php
    namespace NewsApp; 

    $username = "root";
    $dbname = "NewsDB"; 
    $servername = "localhost";
    $password = "";

    try {
        $conn = new \PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    } catch (\PDOException $e) {
        echo "test1";
        $results[] = "Ошибка: " . $e->getMessage();
    } catch (\Error $e) {
        echo "test2";
        $results[] = "Ошибка: " . $e->getMessage();
    }

    class HTMLPage {
        private $conn;
        private $title;
        function __construct($conn,$title) {
            $this->conn = $conn;
            $this->title=$title;
        }

        function header() {
            echo '<div class="header-container">';
            $this->logo();
            echo "<h2>{$this->title}</h2>";
            echo '</div>';
        }
        
        function logo() {
            echo '<img src="Logo.jpg" alt="Логотип" class="logo">';
        }

        function footer() {
            echo "<footer>
                    <p>Copyright © TyumenNews.com</p>
                </footer>";
        }
        function content($newsId) {
            $sql = "SELECT Content, Picture, Title FROM News WHERE ID = :newsId";
            try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':newsId', $newsId, \PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
            catch (\Error $e) {
            $results[] = "Ошибка: " . $e->getMessage();
            }
        
            echo '<div class="content-container">'; 
            foreach ($results as $row) {
                echo "<div class='news-text'>
                        <h3>" . $row['Title'] . "</h3>
                        <p>" . $row['Content'] . "</p>
                      </div>
                      <div class='news-image'>
                        <img src='images/" . $row['Picture'] . "' alt='Иллюстрация'>
                      </div>";
            }
            echo '</div>'; 
        }

        function menu() {
            $sql = "SELECT ID,TITLE FROM NEWS";
            try{
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        catch (\Error $e) {
        $results[] = "Ошибка: " . $e->getMessage();
        }
            
            echo "<div class='menu'><nav><h3>Меню</h3><ul>";
            foreach ($results as $row) {
                echo "<li><a href='item.php?news_id={$row['ID']}'>{$row['TITLE']}</a></li>";
            }
            echo "<li><a href='index.php'>Назад на главную страницу</a></li>";
            echo "</ul></nav></div>";
        }
        function write($newsId) {
            $this->header();
        
            $this->menu();
        
            $this->content($newsId);
        
            $this->footer();
        }
    }
?>

<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
    }
    footer {
        background-color: #f1f1f1;
        text-align: center;
        padding: 10px;
        position: fixed;
        bottom: 0;
        width: 100%;
    }
    .menu {
        position: fixed; 
        right: 0; 
        top: 95;
        width: 50%; 
        height: 100%; 
        padding: 20px; 
        overflow-y: auto; 
    }
   h3{
    text-align: center;
   }
   .header-container {
    display: flex;
    align-items: center;
    justify-content: center; 
    gap: 15px;
    padding: 10px;
    }

    .logo {
        width: 50px;
        height: 50px;
    }
    .content-container {
        width: 45%; 
        padding: 20px;
        margin-right: 50%; 
        overflow-y: auto; 
    }
    .news-image img {
        height: 330px;
        width:400px; 
        text-align: center;
    }
    
   
</style>