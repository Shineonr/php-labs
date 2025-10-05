<?php
    // Устанавливаем размеры изображения
    $imageWidth = 800;
    $imageHeight = 400;
    $image = imagecreatetruecolor($imageWidth, $imageHeight);

    // Цвета
    $blue = imagecolorallocate($image, 0, 0, 255);
    $white = imagecolorallocate($image, 255, 255, 255);
    $yellow = imagecolorallocate($image, 255, 255, 0);
    $green = imagecolorallocate($image, 0, 255, 0);
    $red = imagecolorallocate($image, 255, 0, 0);
    $brown = imagecolorallocate($image, 139, 69, 19);
    $black = imagecolorallocate($image, 0, 0, 0);
    $cyan = imagecolorallocate($image, 146,148,148);
    $orange = imagecolorallocate($image, 255, 165, 0);
    $silver = imagecolorallocate($image, 192, 192, 192);
    $sky=imagecolorallocate($image,128,129,255);
    $door=imagecolorallocate($image,243,126,60);
    $gray = imagecolorallocate($image, 169, 169, 169); 
    $lightSnow = imagecolorallocate($image, 240, 240, 240); 
    
    // Заливка фона
    imagefill($image, 0, 0, $sky);

    // Добавляем "землю" 
    imagefilledarc($image, $imageWidth / 2, $imageHeight , $imageWidth, 250, 180, 360, $lightSnow, IMG_ARC_PIE);

    // Луна
    // Рисуем круг для часов (луну)
    imagefilledellipse($image, 700, 50, 80, 80, $yellow);

    // Стрелка часов
    imageline($image, 700, 50, 700, 15, $black);
    // Добавляем треугольник на вершину стрелки
    $triangle_points = [ 
        695, 20,  
        705, 20,  
        700, 10  
    ];
    imagefilledpolygon($image, $triangle_points, $black); 

    // Добавляем цифры на часы
    imagestring($image, 5, 725, 42, '3', $black);
    imagestring($image, 5, 696, 68, '6', $black);
    imagestring($image, 5, 668, 42, '9', $black);

    imageline($image, 735, 50, 740, 50, $black); // Чёрточка для 3
    imageline($image, 700, 85, 700, 90, $black); // Чёрточка для 6
    imageline($image, 658, 50, 665, 50, $black); // Чёрточка для 9

    // Снег
    for ($i = 0; $i < 500; $i++) {
        imagesetpixel($image, rand(0, $imageWidth), rand(0, $imageHeight), $white);
    }

    // Ёлка
    imagefilledpolygon($image, [300, 150, 250, 250, 350, 250], $green);
    imagefilledpolygon($image, [300, 200, 230, 300, 370, 300], $green);
    imagefilledrectangle($image, 290, 300, 310, 330, $brown);
    $star_points = [
        300, 110,  // Верхняя вершина
        310, 130,  // Правая верхняя
        330, 130,  // Правая средняя
        315, 150,  // Правая нижняя
        320, 170,  // Правая нижняя
        300, 160,  // Средняя
        280, 170,  // Левая нижняя
        285, 150,  // Левая нижняя
        270, 130,  // Левая средняя
        290, 130   // Левая верхняя
    ];
    // Подарки под ёлкой
    // Подарок 1
    imagefilledrectangle($image, 270, 320, 290, 340, $red); 
    imagefilledrectangle($image, 270, 330, 290, 332, $yellow); 
    imagefilledrectangle($image, 260, 320, 262, 340, $yellow); 

    // Подарок 2
    imagefilledrectangle($image, 310, 320, 330, 340, $green); 
    imagefilledrectangle($image, 310, 330, 330, 332, $yellow); 
    imagefilledrectangle($image, 300, 320, 302, 340, $yellow); 

    // Подарок 3
    imagefilledrectangle($image, 350, 320, 370, 340, $blue); 
    imagefilledrectangle($image, 350, 330, 370, 332, $yellow); 
    imagefilledrectangle($image, 340, 320, 342, 340, $yellow); 

    
    // Рисуем звезду
    imagefilledpolygon($image, $star_points, $yellow);
    // Украшения на ёлку
    imagefilledellipse($image, 250, 250, 10, 10, $red);
    imagefilledellipse($image, 280, 280, 10, 10, $yellow);
    imagefilledellipse($image, 290, 250, 10, 10, $red);
    imagefilledellipse($image, 300, 210, 10, 10, $yellow);
    imagefilledellipse($image, 320, 190, 10, 10, $red);
    imagefilledellipse($image, 260, 280, 10, 10, $red);
    imagefilledellipse($image, 330, 250, 10, 10, $yellow);
    imagefilledellipse($image, 280, 280, 10, 10, $yellow);
    imagefilledellipse($image, 270, 220, 10, 10, $yellow); 
    imagefilledellipse($image, 320, 270, 10, 10, $red);   
    imagefilledellipse($image, 340, 230, 10, 10, $yellow); 
    imagefilledellipse($image, 300, 240, 10, 10, $red);   
    imagefilledellipse($image, 280, 190, 10, 10, $yellow); 


    // Снеговик
   // Тело снеговика
    imagefilledellipse($image, 500, 300, 80, 80, $white); // Тело
    // Голова снеговика
    imagefilledellipse($image, 500, 240, 60, 60, $white); // Голова
    // Шляпа снеговика
    imagefilledrectangle($image, 480, 200, 520, 220, $silver); // Шляпа
    // Метла снеговика

    imagesetthickness($image,3);
    // Левая рука 
    imageline($image, 470, 290, 430, 260, $brown); 
    // Правая рука 
    imageline($image, 530, 290, 570, 260, $brown); 
    imagesetthickness($image,1);
    
    // Рот (улыбка)
    imagefilledarc($image, 500, 250, 40, 30, 0, 180, $red, IMG_ARC_NOFILL); // Улыбка

    // нос-морковка
    imagefilledpolygon($image, [500, 240, 510, 245, 500, 250], $orange);

    // глаза
    imagefilledellipse($image, 490, 230, 5, 5, $black);
    imagefilledellipse($image, 510, 230, 5, 5, $black);

    // пуговицы
    imagefilledellipse($image, 500, 280, 5, 5, $black);
    imagefilledellipse($image, 500, 300, 5, 5, $black);
    imagefilledellipse($image, 500, 320, 5, 5, $black);

    // Дом
    imagefilledrectangle($image, 600, 250, 750, 350, $brown); // Основание
    imagefilledpolygon($image, [600, 250, 675, 180, 750, 250], $brown); // Крыша
    imageline($image, 600, 250, 750, 250, $black); // Граница крыши
    // Добавляем снег на верхнюю границу крыши с помощью линий
    imagesetthickness($image,3);
    imageline($image, 600, 250, 675, 180, $lightSnow); // Линия снега на левой части крыши
    imageline($image, 675, 180, 750, 250, $lightSnow);
    imagesetthickness($image,1);
    


    // Окно на крыше 
    imagefilledellipse($image, 675, 215, 30, 30, $yellow); // Окно
    // Оконная рама 
    imageline($image, 655, 215, 705, 215, $brown); // Горизонтальная линия
    imageline($image, 675, 195, 675, 235, $brown); // Вертикальная линия

    // Дымоход
    imagefilledrectangle($image, 700, 180, 720, 240, $brown); // Дымоход (основа)
    imagefilledrectangle($image, 695, 160, 725, 180, $brown); // Верхняя часть дымохода

    // Частицы дыма 
    for ($i = 0; $i < 10; $i++) {
        $x = rand(710, 750);  
        $y = rand(130, 170);  
        imagefilledellipse($image, $x, $y, 5, 5, $gray); // Дым
    }

    // Дверь 
    imagefilledrectangle($image, 620, 290, 660, 350, $door); // Дверь
    // Ручка двери
    imagefilledellipse($image, 650, 320, 10, 10, $black); // Ручка


    // окна к дому
    imagefilledrectangle($image, 675, 280, 735, 320, $yellow); // Второе окно 
    imageline($image, 675, 300, 735, 300, $brown); // Горизонтальная линия
    imageline($image, 705, 280, 705, 320, $brown); // Вертикальная линия


    // Дорога
    imagefilledpolygon($image, [630, 350, 655, 350, 680, 400, 630, 400], $cyan);

    // Добавляем текст
    $fontPath = __DIR__ . '/Lobster-Regular.ttf'; 
    imagettftext($image, 24, 0, 300, 50, $yellow, $fontPath, "С Новым годом!");
    
    imagettftext($image, 10, 0, 10, 20, $black, $fontPath, "Кому: Барской Галине Борисовне");
    imagettftext($image, 10, 0, 10, 40, $black, $fontPath, "От: Шикляева Романа Сергеевича");

    // Устанавливаем заголовок
    header('Content-Type: image/png');

    $file_path = 'newyear_letter.png';
    imagepng($image, $file_path);

    // Выводим изображение
    imagepng($image);
    imagedestroy($image);
?>
