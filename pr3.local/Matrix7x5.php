<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обработка Матрицы 7x5</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2, h3 {
            text-align: center;
            color: #00796b;
        }
        .input-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        input[type="number"] {
            width: 90%;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 3px;
            text-align: center;
        }
        .input-label {
            text-align: center;
            font-size: 0.8em;
            color: #555;
            margin-bottom: 2px;
        }
        input[type="submit"] {
            background-color: #00796b;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #004d40;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        td, th {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        .result-table th {
            background-color: #e0f2f1;
        }
        .highlight {
            background-color: #ffcdd2; /* Подсветка отрицательных чисел */
            color: #d32f2f;
            font-weight: bold;
        }
        .array-b-output {
            background-color: #b2dfdb;
            font-size: 1.2em;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 Ввод Матрицы A (7 Строк, 5 Столбцов)</h2>
    <p style="text-align: center; color: #555;">Введите 35 целых чисел.</p>

    <form method="post">
        <div class="input-grid">
            <?php
            // Константы для размера матрицы
            $N = 7; // Строки
            $M = 5; // Столбцы

            // Создаем 7 * 5 = 35 полей ввода
            for ($i = 0; $i < $N; $i++) {
                for ($j = 0; $j < $M; $j++) {
                    $fieldName = "A[{$i}][{$j}]";
                    $placeholder = "A{$i},{$j}";
                    $value = isset($_POST['A'][$i][$j]) ? htmlspecialchars($_POST['A'][$i][$j]) : '';

                    // Указываем тип 'number' без step='any', так как элементы ЦЕЛЫЕ
                    echo "<input type='number' name='A[{$i}][{$j}]' placeholder='{$placeholder}' value='{$value}' required>";
                }
            }
            ?>
        </div>
        <input type="submit" value="Сформировать Массив B">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['A'])) {

        $A = $_POST['A'];
        $B = []; // Одномерный массив, который будет сформирован
        $N = 7;
        $M = 5;

        // Массив для хранения исходной матрицы (для вывода)
        $A_initial = [];

        // --- 1. Основной Алгоритм ---

        // Внешний цикл по строкам (i)
        for ($i = 0; $i < $N; $i++) {
            $sum_negative = 0; // Инициализируем сумму для текущей строки
            $A_initial[$i] = []; // Инициализация строки для исходной матрицы

            // Внутренний цикл по столбцам (j)
            for ($j = 0; $j < $M; $j++) {
                // Преобразуем ввод в целое число
                $element = intval($A[$i][$j]);
                $A_initial[$i][$j] = $element; // Сохраняем элемент

                // Проверка: Если элемент отрицательный
                if ($element < 0) {
                    $sum_negative += $element; // Суммируем
                }
            }

            // Формирование B: элемент B[i] равен сумме отрицательных элементов строки i
            $B[$i] = $sum_negative;
        }

        // --- 2. Вывод Результатов ---
        echo "<hr>";
        echo "<h3>✅ Результат Обработки Матрицы</h3>";

        // Вывод исходной матрицы
        echo "<h4>Исходная Матрица A (отрицательные элементы выделены)</h4>";
        echo "<table class='result-table'>";
        echo "<tr><th>Строка</th><th>0</th><th>1</th><th>2</th><th>3</th><th>4</th></tr>";
        for ($i = 0; $i < $N; $i++) {
            echo "<tr>";
            echo "<th>$i</th>";
            for ($j = 0; $j < $M; $j++) {
                $element = $A_initial[$i][$j];
                $class = ($element < 0) ? 'highlight' : '';
                echo "<td class='{$class}'>{$element}</td>";
            }
            echo "</tr>";
        }
        echo "</table>";

        // Вывод результирующего массива B
        echo "<h4>Сформированный Одномерный Массив B (Сумма отрицательных элементов строк)</h4>";
        echo "<table class='result-table'>";
        echo "<tr>";
        for ($i = 0; $i < $N; $i++) {
            echo "<th>B[$i]</th>";
        }
        echo "</tr>";
        echo "<tr>";
        for ($i = 0; $i < $N; $i++) {
            echo "<td class='array-b-output'>" . $B[$i] . "</td>";
        }
        echo "</tr>";
        echo "</table>";
    }
    ?>
</div>

</body>
</html>