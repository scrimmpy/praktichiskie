<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обмен Максимальных Элементов Матрицы (4x3)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #007bff;
        }
        h3 {
            color: #333;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        td, th {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        .input-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        input[type="number"] {
            width: 90%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #28a745;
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
            background-color: #1e7e34;
        }
        /* Стили для выделения элементов при выводе */
        .col-0 { background-color: #ffe0b2; } /* Первый столбец */
        .col-2 { background-color: #e0f7fa; } /* Третий столбец */
        .swapped-in { background-color: #c8e6c9; font-weight: bold; } /* Обменянный (полученный) */
        .swapped-out { background-color: #ffcdd2; font-weight: bold; } /* Обмененный (отданный) */
    </style>
</head>
<body>

<div class="container">
    <h2>🔩 Ввод Матрицы A (4 строки, 3 столбца)</h2>
    <p>Введите 12 действительных чисел для матрицы $4 \times 3$.</p>

    <form method="post">
        <div class="input-grid">
            <?php
            // Создаем 4 строки и 3 столбца = 12 полей ввода
            for ($i = 0; $i < 4; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $fieldName = "A[{$i}][{$j}]";
                    $placeholder = "A{$i}{$j}";
                    $value = isset($_POST['A'][$i][$j]) ? htmlspecialchars($_POST['A'][$i][$j]) : '';
                    echo "<input type='number' step='any' name='A[{$i}][{$j}]' placeholder='{$placeholder}' value='{$value}' required>";
                }
            }
            ?>
        </div>
        <input type="submit" value="Найти и Обменять Максимумы">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['A'])) {

        // --- 1. Инициализация Матрицы ---
        // Получаем данные из формы. PHP автоматически создает 2D массив.
        $A = $_POST['A'];

        // Переводим все элементы в числа для корректного сравнения
        for ($i = 0; $i < 4; $i++) {
            for ($j = 0; $j < 3; $j++) {
                $A[$i][$j] = floatval($A[$i][$j]);
            }
        }

        // --- 2. Поиск Max в 1-м столбце (индекс 0) ---
        $max1 = $A[0][0];
        $rowIndex1 = 0;
        for ($i = 1; $i < 4; $i++) {
            if ($A[$i][0] > $max1) {
                $max1 = $A[$i][0];
                $rowIndex1 = $i;
            }
        }

        // --- 3. Поиск Max в 3-м столбце (индекс 2) ---
        $max3 = $A[0][2];
        $rowIndex3 = 0;
        for ($i = 1; $i < 4; $i++) {
            if ($A[$i][2] > $max3) {
                $max3 = $A[$i][2];
                $rowIndex3 = $i;
            }
        }

        // Запоминаем исходную матрицу для вывода
        $A_initial = $A;

        // --- 4. Обмен элементов ---
        $temp = $A[$rowIndex1][0];
        $A[$rowIndex1][0] = $A[$rowIndex3][2];
        $A[$rowIndex3][2] = $temp;

        // --- 5. Вывод результатов ---
        echo "<hr>";
        echo "<h3>Результаты Обмена</h3>";

        echo "<p><strong>Максимум в 1-м столбце:</strong> $max1 (позиция $rowIndex1, 0)</p>";
        echo "<p><strong>Максимум в 3-м столбце:</strong> $max3 (позиция $rowIndex3, 2)</p>";
        echo "<p>Элемент **$max1** из A[$rowIndex1][0] поменялся местами с элементом **$max3** из A[$rowIndex3][2].</p>";

        // Функция для вывода матрицы
        function printMatrix($matrix, $title, $max1_pos, $max3_pos, $is_initial) {
            echo "<h4>$title</h4>";
            echo "<table border='1'>";
            for ($i = 0; $i < 4; $i++) {
                echo "<tr>";
                for ($j = 0; $j < 3; $j++) {
                    $class = "col-$j"; // Для выделения 1-го и 3-го столбцов

                    // Проверка позиций для выделения
                    if ($is_initial) {
                        // Выделяем исходные максимальные
                        if ($i == $max1_pos[0] && $j == $max1_pos[1]) {
                            $class = 'swapped-out';
                        } elseif ($i == $max3_pos[0] && $j == $max3_pos[1]) {
                            $class = 'swapped-out';
                        }
                    } else {
                        // Выделяем обмененные элементы в конечной матрице
                        if ($i == $max1_pos[0] && $j == $max1_pos[1]) {
                            $class = 'swapped-in'; // Получил старый max3
                        } elseif ($i == $max3_pos[0] && $j == $max3_pos[1]) {
                            $class = 'swapped-in'; // Получил старый max1
                        }
                    }

                    echo "<td class='$class'>{$matrix[$i][$j]}</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        }

        // Вывод исходной матрицы
        printMatrix($A_initial, "Исходная Матрица", [$rowIndex1, 0], [$rowIndex3, 2], true);

        // Вывод конечной матрицы
        printMatrix($A, "Матрица после Обмена", [$rowIndex1, 0], [$rowIndex3, 2], false);
    }
    ?>
</div>

</body>
</html>