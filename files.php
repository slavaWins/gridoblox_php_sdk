<?php
// 1. Разрешаем CORS для любых доменов и методов
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
    header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");

// Если это предварительный запрос OPTIONS, сразу выходим с кодом 200
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }

// 2. Получаем запрашиваемый путь из параметров
    $requestedParam = isset($_GET['file']) ? $_GET['file'] : '';

// --- ЗАЩИТА И БЕЗОПАСНОСТЬ ---
// Удаляем любые попытки использовать ../ или подобные переходы по директориям
    $cleanPath = str_replace(array('../', '..\\', '..'), '', $requestedParam);

// Базовая папка, где лежат картинки (внутри папки dev)
    $baseDir = __DIR__.'/assets/img/';

// Убираем префикс "img/", если он пришел из .htaccess, чтобы не дублировать
    if (strpos($cleanPath, 'img/') === 0) {
        $cleanPath = substr($cleanPath, 4);
    }

// Собираем полный финальный путь к файлу на сервере
    $realFilePath = realpath($baseDir . $cleanPath);

// Строгая проверка: файл должен существовать и находиться ТОЛЬКО внутри $baseDir
    if (!$realFilePath || strpos($realFilePath, realpath($baseDir)) !== 0 || !is_file($realFilePath)) {
        http_response_code(404);
        header("Content-Type: text/plain; charset=utf-8");
        echo "Файл не найден или доступ ограничен.";
        exit();
    }

// 3. ПРОВЕРКА РАСШИРЕНИЯ И ОТДАЧА КАРТИНКИ
    $extension = strtolower(pathinfo($realFilePath, PATHINFO_EXTENSION));

    if ($extension === 'png') {
        header("Content-Type: image/png");
    } elseif ($extension === 'jpg' || $extension === 'jpeg') {
        header("Content-Type: image/jpeg");
    } else {
        // Если расширение не png и не jpg, запрещаем отдачу
        http_response_code(403);
        header("Content-Type: text/plain; charset=utf-8");
        echo "Разрешены только файлы PNG и JPG.";
        exit();
    }

// Выводим размер файла для корректной загрузки
    header("Content-Length: " . filesize($realFilePath));

// Читаем и отдаем картинку в Postman/браузер
    readfile($realFilePath);
    exit();
