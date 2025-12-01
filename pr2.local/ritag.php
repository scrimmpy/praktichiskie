<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обработка Массива</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 90%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #28a745;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
        }
        .result p {
            margin: 5px 0;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Обработка Массива из 12 Элементов</h2>

    <form method="post">
        <?php for ($i = 0; $i < 12; $i++): ?>
            <label for="num_<?php echo $i; ?>">Элемент <?php echo $i + 1; ?> (действительное число):</label>
            <input type="number" step="any" name="numbers[]" id="num_<?php echo $i; ?>" required value="<?php echo isset($_POST['numbers'][$i]) ? htmlspecialchars($_POST['numbers'][$i]) : ''; ?>">
        <?php endfor; ?>
        <input type="submit" value="Обработать Массив">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['numbers'])) {
        // 1. Ввод массива (получение из формы)
        // Фильтруем и приводим к типу float (действительное число)
        $array = array_map('floatval', $_POST['numbers']);

        // Проверка, что было введено ровно 12 элементов
        if (count($array) != 12) {
            echo "<p class='error'>Ошибка: Должно быть введено ровно 12 элементов.</p>";
        } else {
            // 2. Сортировка элементов в порядке убывания (Descending)
            // rsort() - встроенная функция PHP для сортировки массива в обратном порядке (по убыванию).
            // Сортировка происходит "на месте" (изменяет сам $array).
            $is_sorted = rsort($array);

            if ($is_sorted) {
                // 3. Вычисление суммы максимального и минимального элементов
                // Максимальный элемент в отсортированном по убыванию массиве - это первый элемент (индекс 0).
                $max_element = $array[0];

                // Минимальный элемент в отсортированном по убыванию массиве - это последний элемент (индекс 11, так как всего 12 элементов).
                $min_element = $array[11];

                // Вычисление суммы
                $sum = $max_element + $min_element;

                // 4. Вывод результатов
                echo "<div class='result'>";
                echo "<h3>✅ Результаты:</h3>";
                echo "<p><strong>Отсортированный массив (по убыванию):</strong><br>";
                echo implode(", ", $array) . "</p>";
                echo "<p><strong>Максимальный элемент:</strong> " . $max_element . "</p>";
                echo "<p><strong>Минимальный элемент:</strong> " . $min_element . "</p>";
                echo "<p><strong>Сумма максимального и минимального элементов:</strong> <strong>" . $sum . "</strong></p>";
                echo "</div>";
            } else {
                echo "<p class='error'>Ошибка: Не удалось отсортировать массив.</p>";
            }
        }
    }
    ?>
</div>

</body>
</html>