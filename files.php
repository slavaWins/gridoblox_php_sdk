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

    //$cleanPath = strtolower($cleanPath);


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


        function trimImage($filePath) {
            // Проверяем, существует ли уже обрезанная версия
            $pathInfo = pathinfo($filePath);
            $trimmedPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '__trim.png';

            // Если обрезанная версия существует и новее оригинала - возвращаем её
            if (file_exists($trimmedPath) && filemtime($trimmedPath) >= filemtime($filePath)) {
                return $trimmedPath;
            }

            // Проверяем, что файл PNG
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            if ($extension !== 'png') {
                return $filePath; // Для JPG просто возвращаем оригинал
            }

            // Загружаем изображение
            $image = imagecreatefrompng($filePath);
            if (!$image) {
                return $filePath;
            }

            $width = imagesx($image);
            $height = imagesy($image);

            // Находим границы непрозрачных пикселей
            $minX = $width;
            $maxX = 0;
            $minY = $height;
            $maxY = 0;

            // Проверяем только каждый 4-й пиксель для оптимизации
            $step = 4;

            for ($y = 0; $y < $height; $y += $step) {
                for ($x = 0; $x < $width; $x += $step) {
                    $color = imagecolorat($image, $x, $y);
                    $alpha = ($color >> 24) & 0x7F; // Получаем альфа-канал (0 = полностью непрозрачный, 127 = прозрачный)

                    // Если пиксель не полностью прозрачный
                    if ($alpha < 120) { // Немного отступаем от полной прозрачности
                        if ($x < $minX) $minX = $x;
                        if ($x > $maxX) $maxX = $x;
                        if ($y < $minY) $minY = $y;
                        if ($y > $maxY) $maxY = $y;
                    }
                }
            }

            // Если не нашли непрозрачных пикселей, возвращаем оригинал
            if ($minX > $maxX || $minY > $maxY) {
                imagedestroy($image);
                return $filePath;
            }

            // Добавляем небольшой отступ (2 пикселя) для безопасности
            $padding = 2;
            $minX = max(0, $minX - $padding);
            $maxX = min($width - 1, $maxX + $padding);
            $minY = max(0, $minY - $padding);
            $maxY = min($height - 1, $maxY + $padding);

            // Вычисляем новые размеры
            $newWidth = $maxX - $minX + 1;
            $newHeight = $maxY - $minY + 1;

            // Создаем новое изображение с прозрачностью
            $trimmed = imagecreatetruecolor($newWidth, $newHeight);
            imagesavealpha($trimmed, true);
            $transparent = imagecolorallocatealpha($trimmed, 0, 0, 0, 127);
            imagefill($trimmed, 0, 0, $transparent);

            // Копируем обрезанную область
            imagecopy($trimmed, $image, 0, 0, $minX, $minY, $newWidth, $newHeight);

            // Сохраняем как PNG
            imagepng($trimmed, $trimmedPath);

            // Освобождаем память
            imagedestroy($image);
            imagedestroy($trimmed);

            return $trimmedPath;
        }

    if (isset($_GET['trim'])) {
        // Для PNG применяем обрезку
        if ($extension === 'png') {
            $fileToServe = trimImage($realFilePath);
        } else {
            $fileToServe = $realFilePath; // Для JPG просто используем оригинал
        }
    } else {
        $fileToServe = $realFilePath;
    }

// Выводим размер файла
    header("Content-Length: " . filesize($fileToServe));

// Читаем и отдаем картинку
    readfile($fileToServe);
    exit();
