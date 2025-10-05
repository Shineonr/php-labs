<?php
$xmlFile = 'cinema_structure.xml';
$xml = simplexml_load_file($xmlFile);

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

function getAllExistingCodes($xml) {
    $codes = [];
    foreach ($xml->Theater as $theater) {
        foreach ($theater->Movie as $movie) {
            foreach ($movie->Genre as $genre) {
                $codes[] = (string)$genre->Code;
            }
            foreach ($movie->Director as $director) {
                $codes[] = (string)$director->Code;
            }
            foreach ($movie->Screenwriter as $screenwriter) {
                $codes[] = (string)$screenwriter->Code;
            }
            foreach ($movie->Actor as $actor) {
                $codes[] = (string)$actor->Code;
            }
        }
    }
    return $codes;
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
            
            foreach ($xml->Theater as $theater) {
                foreach ($theater->Movie as $movie) {
                    if ($movie->Code == $input['code']) {
                        $movie->Title = htmlspecialchars($input['data']['title']);
                        $movie->ReleaseYear = (int)$input['data']['year'];

                        $existingCodes = getAllExistingCodes($xml);
                        $oldCodes = [
                            'genre' => [],
                            'director' => [],
                            'screenwriter' => [],
                            'actor' => []
                        ];

                        foreach ($movie->Genre as $genre) {
                            $oldCodes['genre'][] = (string)$genre->Code;
                        }
                        foreach ($movie->Director as $director) {
                            $oldCodes['director'][] = (string)$director->Code;
                        }
                        foreach ($movie->Screenwriter as $screenwriter) {
                            $oldCodes['screenwriter'][] = (string)$screenwriter->Code;
                        }
                        foreach ($movie->Actor as $actor) {
                            $oldCodes['actor'][] = (string)$actor->Code;
                        }

                        unset($movie->Genre);
                        unset($movie->Director);
                        unset($movie->Screenwriter);
                        unset($movie->Actor);

                        foreach ($input['data']['genre'] as $index => $genre) {
                            $genre = trim($genre);
                            if (!empty($genre)) {
                                $newGenre = $movie->addChild('Genre');
                                $code = isset($oldCodes['genre'][$index]) ? $oldCodes['genre'][$index] : generateUniqueNumericCode($existingCodes);
                                $newGenre->addChild('Code', $code);
                                $newGenre->addChild('Name', htmlspecialchars($genre));
                                $existingCodes[] = $code;
                            }
                        }

                        foreach ($input['data']['director'] as $index => $director) {
                            $director = trim($director);
                            if (!empty($director)) {
                                $newDirector = $movie->addChild('Director');
                                $code = isset($oldCodes['director'][$index]) ? $oldCodes['director'][$index] : generateUniqueNumericCode($existingCodes);
                                $newDirector->addChild('Code', $code);
                                $newDirector->addChild('FullName', htmlspecialchars($director));
                                $existingCodes[] = $code;
                            }
                        }

                        foreach ($input['data']['screenwriter'] as $index => $screenwriter) {
                            $screenwriter = trim($screenwriter);
                            if (!empty($screenwriter)) {
                                $newScreenwriter = $movie->addChild('Screenwriter');
                                $code = isset($oldCodes['screenwriter'][$index]) ? $oldCodes['screenwriter'][$index] : generateUniqueNumericCode($existingCodes);
                                $newScreenwriter->addChild('Code', $code);
                                $newScreenwriter->addChild('FullName', htmlspecialchars($screenwriter));
                                $existingCodes[] = $code;
                            }
                        }

                        foreach ($input['data']['actor'] as $index => $actor) {
                            $actor = trim($actor);
                            if (!empty($actor)) {
                                $newActor = $movie->addChild('Actor');
                                $code = isset($oldCodes['actor'][$index]) ? $oldCodes['actor'][$index] : generateUniqueNumericCode($existingCodes);
                                $newActor->addChild('Code', $code);
                                $newActor->addChild('FullName', htmlspecialchars($actor));
                                $existingCodes[] = $code;
                            }
                        }

                        $rental = $movie->Rental;
                        $rental->RentalPeriod->StartDate = htmlspecialchars($input['data']['rentalPeriod']['startDate']);
                        $rental->RentalPeriod->EndDate = htmlspecialchars($input['data']['rentalPeriod']['endDate']);

                        unset($movie->Rental->Hall);
                        foreach ($input['data']['halls'] as $hallNumber) {
                            $hallNumber = trim($hallNumber);
                            if (!empty($hallNumber)) {
                                $newHall = $movie->Rental->addChild('Hall');
                                $newHall->addChild('Number', (int)$hallNumber);
                            }
                        }

                        unset($movie->Rental->Session);
                        foreach ($input['data']['sessions'] as $sessionTime) {
                            $sessionTime = trim($sessionTime);
                            if (!empty($sessionTime)) {
                                $newSession = $movie->Rental->addChild('Session');
                                $newSession->addChild('Time', htmlspecialchars($sessionTime));
                            }
                        }

                        $xml->asXML($xmlFile);
                        echo json_encode(['success' => true, 'message' => 'Данные обновлены']);
                        exit();
                    }
                }
            }
        }

        if ($input['action'] === 'delete') {
            $code = (int)$input['code'];  
            if (!empty($code)) {
                foreach ($xml->Theater as $theater) {
                    foreach ($theater->Movie as $movie) {
                        if ((int)$movie->Code === $code) {  
                            $dom = dom_import_simplexml($movie);
                            $dom->parentNode->removeChild($dom);
                            $xml->asXML($xmlFile);
                            echo json_encode(["success" => true, "message" => "Фильм удалён!"]);
                            exit;
                        }
                    }
                }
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
                echo json_encode(['success' => false, 'message' => 'Некорректный год выпуска (должен быть между 1900 и '.(date('Y'))]);
                exit();
            }
            if (empty($theaterName)) {
                echo json_encode(['success' => false, 'message' => 'Выберите кинотеатр']);
                exit();
            }
            
            foreach ($xml->Theater as $theater) {
                foreach ($theater->Movie as $movie) {
                    if ((string)$movie->Code === $code) {
                        echo json_encode(['success' => false, 'message' => 'Фильм с таким кодом уже существует']);
                        exit();
                    }
                }
            }
            
            $existingCodes = getAllExistingCodes($xml);
            
            foreach ($xml->Theater as $theater) {
                if ((string)$theater['name'] === $theaterName) {
                    $newMovie = $theater->addChild('Movie');
                    $newMovie->addChild('Code', htmlspecialchars($code));
                    $newMovie->addChild('Title', htmlspecialchars($title));
                    $newMovie->addChild('ReleaseYear', (int)$year);
                    
                    $genre = $newMovie->addChild('Genre');
                    $genre->addChild('Code', generateUniqueNumericCode($existingCodes));
                    $genre->addChild('Name', 'Не указан');
                    $existingCodes[] = (string)$genre->Code;
                    
                    $director = $newMovie->addChild('Director');
                    $director->addChild('Code', generateUniqueNumericCode($existingCodes));
                    $director->addChild('FullName', 'Не указан');
                    $existingCodes[] = (string)$director->Code;
                    
                    $screenwriter = $newMovie->addChild('Screenwriter');
                    $screenwriter->addChild('Code', generateUniqueNumericCode($existingCodes));
                    $screenwriter->addChild('FullName', 'Не указан');
                    $existingCodes[] = (string)$screenwriter->Code;
                    
                    $actor = $newMovie->addChild('Actor');
                    $actor->addChild('Code', generateUniqueNumericCode($existingCodes));
                    $actor->addChild('FullName', 'Не указан');
                    $existingCodes[] = (string)$actor->Code;
                    
                    $rental = $newMovie->addChild('Rental');
                    $rentalPeriod = $rental->addChild('RentalPeriod');
                    $rentalPeriod->addChild('StartDate', 'Не указан');
                    $rentalPeriod->addChild('EndDate', 'Не указан');
                    $rental->addChild('Session')->addChild('Time', 'Не указан');
                    $rental->addChild('Hall')->addChild('Number', 'Не указан');
                    
                    $xml->asXML($xmlFile);
                    echo json_encode(['success' => true, 'message' => 'Фильм успешно добавлен']);
                    exit();
                }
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