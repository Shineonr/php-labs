<?php
    require_once "html.php";

    use NewsApp\HTMLPage; 

    $page = new HTMLPage($conn,"Лента новостей"); 

    $page->header();
    $page->menu();
    $page->footer();
?>
