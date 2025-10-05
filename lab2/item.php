<?php
    require_once "html.php";

    use NewsApp\HTMLPage; 

    $page = new HTMLPage($conn,"Лента новостей"); 

    if (isset($_GET['news_id']) && is_numeric($_GET['news_id'])) {
        $news_id = $_GET['news_id'];
        $page->write($news_id);
    }
    
?>
