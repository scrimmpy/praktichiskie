<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задача 2: Сумма квадратов</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; }
        .container {
            max-width: 400px;
            margin: 50px auto;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background-color: #0056b3; }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            font-size: 1.1em;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Сумма квадратов чисел от M до N</h2>
    <form method="POST">
        <label for="m">Начальное число (M):</label>
        <input type="number" id="m" name="m" required value="<?php echo isset($_POST['m']) ? htmlspecialchars($_POST['m']) : ''; ?>">
        <label for="n">Конечное число (N):</label>
        <input type="number" id="n" name="n" required value="<?php echo isset($_POST['n']) ? htmlspecialchars($_POST['n']) : ''; ?>">
        <button type="submit" name="calculate">Рассчитать сумму</button>
    </form>

    <?php
    if (isset($_POST['calculate'])) {


        $m = isset($_POST['m']) ? (int)$_POST['m'] : 0;
        $n = isset($_POST['n']) ? (int)$_POST['n'] : 0;

        //  Инициализация переменных и подготовка диапазона
        $sum_of_squares = 0;

        // Определяем начало и конец диапазона, чтобы не зависеть от порядка ввода
        $start = min($m, $n);
        $end = max($m, $n);

        // Вычисление: Цикл итерации
        // $i будет последовательно принимать значения от $start до $end
        for ($i = $start; $i <= $end; $i++) {
            // Вычисляем квадрат текущего числа и прибавляем его к общей сумме
            $square = $i * $i;
            $sum_of_squares += $square;
        }

        // 4. Вывод результата
        // Отображаем диапазон корректно для пользователя
        $range_display = ($m <= $n) ? "$m до $n" : "$n до $m";

        echo "<div class='result'>";
        echo "<b>Результат расчета:</b><br>";
        echo "Сумма квадратов чисел от $range_display равна: <b>" . $sum_of_squares . "</b>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>