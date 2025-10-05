<?php
$xmlFile = 'cinema_structure.xml';
$dom = new DOMDocument();

if (!file_exists($xmlFile)) {
    die("XML файл не найден: $xmlFile");
}

if (!$dom->load($xmlFile)) {
    die("Ошибка загрузки XML файла");
}

function validateYear($year) {
    $currentYear = date('Y');
    if (!is_numeric($year)) {
        return false;
    }
    $year = (int)$year;
    return $year >= 1900 && $year <= $currentYear +1;
}

function validateCode($code) {
    return preg_match('/^[A-Za-z0-9_\-]{1,20}$/', $code);
}

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function generateUniqueNumericCode($existingCodes = [], $min = 100, $max = 9999) {
    do {
        $code = rand($min, $max);
    } while (in_array($code, $existingCodes));
    return $code;
}

function getAllExistingCodes($dom) {
    $codes = [];
    $xpath = new DOMXPath($dom);
    
    $genres = $xpath->query("//Genre/Code");
    foreach ($genres as $genre) {
        $codes[] = $genre->nodeValue;
    }
    
    $directors = $xpath->query("//Director/Code");
    foreach ($directors as $director) {
        $codes[] = $director->nodeValue;
    }
    
    $screenwriters = $xpath->query("//Screenwriter/Code");
    foreach ($screenwriters as $screenwriter) {
        $codes[] = $screenwriter->nodeValue;
    }
    
    $actors = $xpath->query("//Actor/Code");
    foreach ($actors as $actor) {
        $codes[] = $actor->nodeValue;
    }
    
    return $codes;
}

function removeElementsByTagName(DOMNode $parent, string $tagName): void {
    if ($parent instanceof DOMElement) {
        $nodes = $parent->getElementsByTagName($tagName);
        
        $nodesToRemove = [];
        foreach ($nodes as $node) {
            $nodesToRemove[] = $node;
        }
        
        foreach ($nodesToRemove as $node) {
            if ($node->parentNode) {
                $node->parentNode->removeChild($node);
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input === null) {
        echo json_encode(['success' => false, 'message' => 'Ошибка декодирования JSON']);
        exit();
    }

    if (isset($input['action'])) {
        if ($input['action'] === 'edit') {
            if (empty($input['data']['title']) || strlen($input['data']['title']) > 100) {
                echo json_encode(['success' => false, 'message' => 'Название фильма должно быть от 1 до 100 символов']);
                exit();
            }
            
            if (!validateYear($input['data']['year'])) {
                echo json_encode(['success' => false, 'message' => 'Некорректный год выпуска']);
                exit();
            }
            
            if (empty($input['data']['genre']) || !is_array($input['data']['genre'])) {
                echo json_encode(['success' => false, 'message' => 'Укажите хотя бы один жанр']);
                exit();
            }
            
            foreach ($input['data']['genre'] as $genre) {
                if (empty(trim($genre))) {
                    echo json_encode(['success' => false, 'message' => 'Жанр не может быть пустым']);
                    exit();
                }
            }
            
            if (!validateDate($input['data']['rentalPeriod']['startDate'])) {
                echo json_encode(['success' => false, 'message' => 'Некорректная дата начала проката']);
                exit();
            }
            
            if (!validateDate($input['data']['rentalPeriod']['endDate'])) {
                echo json_encode(['success' => false, 'message' => 'Некорректная дата окончания проката']);
                exit();
            }
            
            if (strtotime($input['data']['rentalPeriod']['startDate']) > strtotime($input['data']['rentalPeriod']['endDate'])) {
                echo json_encode(['success' => false, 'message' => 'Дата начала проката должна быть раньше даты окончания']);
                exit();
            }
            
            if (empty($input['data']['halls']) || !is_array($input['data']['halls'])) {
                echo json_encode(['success' => false, 'message' => 'Укажите хотя бы один зал']);
                exit();
            }
            
            foreach ($input['data']['halls'] as $hall) {
                if (!preg_match('/^[0-9]{1,3}$/', trim($hall))) {
                    echo json_encode(['success' => false, 'message' => 'Номер зала должен быть числом от 1 до 999']);
                    exit();
                }
            }
            
            if (empty($input['data']['sessions']) || !is_array($input['data']['sessions'])) {
                echo json_encode(['success' => false, 'message' => 'Укажите хотя бы один сеанс']);
                exit();
            }
            
            foreach ($input['data']['sessions'] as $session) {
                if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', trim($session))) {
                    echo json_encode(['success' => false, 'message' => 'Некорректное время сеанса (используйте формат HH:MM)']);
                    exit();
                }
            }
            
            $xpath = new DOMXPath($dom);
            $movies = $xpath->query("//Movie[Code='{$input['code']}']");
            
            if ($movies->length > 0) {
                /** @var DOMElement $movie */
                $movie = $movies->item(0);
                
                $movie->getElementsByTagName('Title')->item(0)->nodeValue = htmlspecialchars($input['data']['title']);
                $movie->getElementsByTagName('ReleaseYear')->item(0)->nodeValue = (int)$input['data']['year'];
                
                $oldCodes = [
                    'genre' => [],
                    'director' => [],
                    'screenwriter' => [],
                    'actor' => []
                ];
                
                $genres = $movie->getElementsByTagName('Genre');
                foreach ($genres as $genre) {
                    $codeNode = $genre->getElementsByTagName('Code')->item(0);
                    if ($codeNode) {
                        $oldCodes['genre'][] = $codeNode->nodeValue;
                    }
                }
                
                $directors = $movie->getElementsByTagName('Director');
                foreach ($directors as $director) {
                    $codeNode = $director->getElementsByTagName('Code')->item(0);
                    if ($codeNode) {
                        $oldCodes['director'][] = $codeNode->nodeValue;
                    }
                }
                
                $screenwriters = $movie->getElementsByTagName('Screenwriter');
                foreach ($screenwriters as $screenwriter) {
                    $codeNode = $screenwriter->getElementsByTagName('Code')->item(0);
                    if ($codeNode) {
                        $oldCodes['screenwriter'][] = $codeNode->nodeValue;
                    }
                }
                
                $actors = $movie->getElementsByTagName('Actor');
                foreach ($actors as $actor) {
                    $codeNode = $actor->getElementsByTagName('Code')->item(0);
                    if ($codeNode) {
                        $oldCodes['actor'][] = $codeNode->nodeValue;
                    }
                }
                
                removeElementsByTagName($movie, 'Genre');
                removeElementsByTagName($movie, 'Director');
                removeElementsByTagName($movie, 'Screenwriter');
                removeElementsByTagName($movie, 'Actor');
                
                $existingCodes = getAllExistingCodes($dom);
                
                foreach ($input['data']['genre'] as $index => $genre) {
                    $genre = trim($genre);
                    if (!empty($genre)) {
                        $newGenre = $movie->appendChild($dom->createElement('Genre'));
                        $code = isset($oldCodes['genre'][$index]) ? $oldCodes['genre'][$index] : generateUniqueNumericCode($existingCodes);
                        $newGenre->appendChild($dom->createElement('Code', $code));
                        $newGenre->appendChild($dom->createElement('Name', htmlspecialchars($genre)));
                        $existingCodes[] = $code;
                    }
                }
                
                foreach ($input['data']['director'] as $index => $director) {
                    $director = trim($director);
                    if (!empty($director)) {
                        $newDirector = $movie->appendChild($dom->createElement('Director'));
                        $code = isset($oldCodes['director'][$index]) ? $oldCodes['director'][$index] : generateUniqueNumericCode($existingCodes);
                        $newDirector->appendChild($dom->createElement('Code', $code));
                        $newDirector->appendChild($dom->createElement('FullName', htmlspecialchars($director)));
                        $existingCodes[] = $code;
                    }
                }
                
                foreach ($input['data']['screenwriter'] as $index => $screenwriter) {
                    $screenwriter = trim($screenwriter);
                    if (!empty($screenwriter)) {
                        $newScreenwriter = $movie->appendChild($dom->createElement('Screenwriter'));
                        $code = isset($oldCodes['screenwriter'][$index]) ? $oldCodes['screenwriter'][$index] : generateUniqueNumericCode($existingCodes);
                        $newScreenwriter->appendChild($dom->createElement('Code', $code));
                        $newScreenwriter->appendChild($dom->createElement('FullName', htmlspecialchars($screenwriter)));
                        $existingCodes[] = $code;
                    }
                }
                
                foreach ($input['data']['actor'] as $index => $actor) {
                    $actor = trim($actor);
                    if (!empty($actor)) {
                        $newActor = $movie->appendChild($dom->createElement('Actor'));
                        $code = isset($oldCodes['actor'][$index]) ? $oldCodes['actor'][$index] : generateUniqueNumericCode($existingCodes);
                        $newActor->appendChild($dom->createElement('Code', $code));
                        $newActor->appendChild($dom->createElement('FullName', htmlspecialchars($actor)));
                        $existingCodes[] = $code;
                    }
                }
                

                $rental = $movie->getElementsByTagName('Rental')->item(0);
                $rentalPeriod = $rental->getElementsByTagName('RentalPeriod')->item(0);
                $rentalPeriod->getElementsByTagName('StartDate')->item(0)->nodeValue = htmlspecialchars($input['data']['rentalPeriod']['startDate']);
                $rentalPeriod->getElementsByTagName('EndDate')->item(0)->nodeValue = htmlspecialchars($input['data']['rentalPeriod']['endDate']);
                
                removeElementsByTagName($rental, 'Hall');
                foreach ($input['data']['halls'] as $hallNumber) {
                    $hallNumber = trim($hallNumber);
                    if (!empty($hallNumber)) {
                        $newHall = $rental->appendChild($dom->createElement('Hall'));
                        $newHall->appendChild($dom->createElement('Number', (int)$hallNumber));
                    }
                }
                
                removeElementsByTagName($rental, 'Session');
                foreach ($input['data']['sessions'] as $sessionTime) {
                    $sessionTime = trim($sessionTime);
                    if (!empty($sessionTime)) {
                        $newSession = $rental->appendChild($dom->createElement('Session'));
                        $newSession->appendChild($dom->createElement('Time', htmlspecialchars($sessionTime)));
                    }
                }
                
                $dom->save($xmlFile);
                echo json_encode(['success' => true, 'message' => 'Данные обновлены']);
                exit();
            }
        }
        
        if ($input['action'] === 'delete') {
            $code = (int)$input['code'];
            $xpath = new DOMXPath($dom);
            $movies = $xpath->query("//Movie[Code='$code']");
            
            if ($movies->length > 0) {
                /** @var DOMElement $movie */
                $movie = $movies->item(0);
                $movie->parentNode->removeChild($movie);
                $dom->save($xmlFile);
                echo json_encode(["success" => true, "message" => "Фильм удалён!"]);
                exit();
            }
        }
        
        if ($input['action'] === 'add') {
            $title = trim($input['title']);
            $code = trim($input['code']);
            $year = trim($input['year']);
            $theaterName = trim($input['theater']);
            
            if (empty($title) || strlen($title) > 100) {
                echo json_encode(['success' => false, 'message' => 'Название фильма должно быть от 1 до 100 символов']);
                exit();
            }
            
            if (!validateCode($code)) {
                echo json_encode(['success' => false, 'message' => 'Код фильма должен содержать только буквы, цифры, дефисы и подчеркивания (макс. 20 символов)']);
                exit();
            }
            
            if (!validateYear($year)) {
                echo json_encode(['success' => false, 'message' => 'Некорректный год выпуска (должен быть между 1895 и '.(date('Y')+5)]);
                exit();
            }
            
            if (empty($theaterName)) {
                echo json_encode(['success' => false, 'message' => 'Выберите кинотеатр']);
                exit();
            }
            
            $xpath = new DOMXPath($dom);
            $existing = $xpath->query("//Movie[Code='$code']");
            if ($existing->length > 0) {
                echo json_encode(['success' => false, 'message' => 'Фильм с таким кодом уже существует']);
                exit();
            }
            
            $theaters = $xpath->query("//Theater[@name='$theaterName']");
            if ($theaters->length > 0) {
                /** @var DOMElement $theater */
                $theater = $theaters->item(0);
                
                $existingCodes = getAllExistingCodes($dom);
                
                $newMovie = $theater->appendChild($dom->createElement('Movie'));
                $newMovie->appendChild($dom->createElement('Code', htmlspecialchars($code)));
                $newMovie->appendChild($dom->createElement('Title', htmlspecialchars($title)));
                $newMovie->appendChild($dom->createElement('ReleaseYear', (int)$year));
                
                $genre = $newMovie->appendChild($dom->createElement('Genre'));
                $genre->appendChild($dom->createElement('Code', generateUniqueNumericCode($existingCodes)));
                $genre->appendChild($dom->createElement('Name', 'Не указан'));
                $existingCodes[] = $genre->getElementsByTagName('Code')->item(0)->nodeValue;
                
                $director = $newMovie->appendChild($dom->createElement('Director'));
                $director->appendChild($dom->createElement('Code', generateUniqueNumericCode($existingCodes)));
                $director->appendChild($dom->createElement('FullName', 'Не указан'));
                $existingCodes[] = $director->getElementsByTagName('Code')->item(0)->nodeValue;
                
                $screenwriter = $newMovie->appendChild($dom->createElement('Screenwriter'));
                $screenwriter->appendChild($dom->createElement('Code', generateUniqueNumericCode($existingCodes)));
                $screenwriter->appendChild($dom->createElement('FullName', 'Не указан'));
                $existingCodes[] = $screenwriter->getElementsByTagName('Code')->item(0)->nodeValue;
                
                $actor = $newMovie->appendChild($dom->createElement('Actor'));
                $actor->appendChild($dom->createElement('Code', generateUniqueNumericCode($existingCodes)));
                $actor->appendChild($dom->createElement('FullName', 'Не указан'));
                $existingCodes[] = $actor->getElementsByTagName('Code')->item(0)->nodeValue;

                $rental = $newMovie->appendChild($dom->createElement('Rental'));
                $rentalPeriod = $rental->appendChild($dom->createElement('RentalPeriod'));
                $rentalPeriod->appendChild($dom->createElement('StartDate', 'Не указан'));
                $rentalPeriod->appendChild($dom->createElement('EndDate', 'Не указан'));
                $rental->appendChild($dom->createElement('Session'))->appendChild($dom->createElement('Time', 'Не указан'));
                $rental->appendChild($dom->createElement('Hall'))->appendChild($dom->createElement('Number', 'Не указан'));
                
                $dom->save($xmlFile);
                echo json_encode(['success' => true, 'message' => 'Фильм успешно добавлен']);
                exit();
            }
            
            echo json_encode(['success' => false, 'message' => 'Кинотеатр не найден']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Отсутствует параметр action']);
        exit();
    }
}
?>