<?php
$file1 = 'file1.txt';
$file2 = 'file2.txt';
$outputFile = 'result.txt';

// Проверка наличия файлов
if (!file_exists($file1) || !file_exists($file2) || !file_exists($outputFile)) {
    die("Файлы не найдены!");
}

// Проверка на текст в файлах
if (filesize('file1.txt') == 0 || filesize('file2.txt') == 0) {
    echo "Ошибка: Отсутствуют данные для изъятия!" . "<br>";
    exit;
}
// Чтение содержимого
$content1 = file_get_contents($file1);
$content2 = file_get_contents($file2);

// Разбиваем по строкам
$lines1 = explode("\n", $content1);
$lines2 = explode("\n", $content2);

foreach ($lines1 as $line) {
    $clean = trim($line);
    if (!empty($clean)) {
        $allSentences[] = $clean;
    }
}

foreach ($lines2 as $line) {
    $clean = trim($line);
    if (!empty($clean)) {
        $allSentences[] = $clean;
    }
}

// Удаление дубликатов
$uniqueSentences = array_unique($allSentences);
$uniqueSentences = array_filter($uniqueSentences);

// Записываем результат
file_put_contents($outputFile, implode(PHP_EOL, $uniqueSentences));
$inputCount = count($allSentences);
$outputCount = count($uniqueSentences);
$duplicateCount = $inputCount - $outputCount;

echo "Результат:" . PHP_EOL . "<br>" ;
echo "Всего предложений: $inputCount" . PHP_EOL . "<br>" ;
echo "Уникальных: $outputCount" . PHP_EOL . "<br>" ;
echo "Дубликатов удалено: $duplicateCount" . PHP_EOL . "<br>" ;

// Выводим содержимое для проверки
echo PHP_EOL . "Содержимое result.txt:" . PHP_EOL;
echo file_get_contents($outputFile);
