<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Площадь Пятиугольника</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e9f0f9;
            padding: 20px;
        }
        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0056b3;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
        }
        .input-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }
        .input-pair {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            background-color: #f7f9fc;
        }
        .input-pair label {
            font-weight: bold;
            color: #333;
            margin-right: 10px;
            width: 50px;
        }
        input[type="number"] {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            display: block;
            width: 100%;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #1e8736;
        }
        .result {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #007bff;
            background-color: #e6f7ff;
            border-radius: 8px;
        }
        .result p {
            font-size: 18px;
            line-height: 1.6;
        }
        .result strong {
            color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📐 Расчет Площади Пятиугольника (Метод Триангуляции)</h2>

    <form method="post">
        <div class="input-grid">
            <?php
            // Создаем 5 пар полей для координат (x, y)
            for ($i = 1; $i <= 5; $i++) {
                $x_name = "x{$i}";
                $y_name = "y{$i}";
                $x_value = isset($_POST[$x_name]) ? htmlspecialchars($_POST[$x_name]) : '';
                $y_value = isset($_POST[$y_name]) ? htmlspecialchars($_POST[$y_name]) : '';

                echo "<div class='input-pair'>";
                echo "<label for='{$x_name}'>V{$i} (x):</label>";
                echo "<input type='number' step='any' name='{$x_name}' id='{$x_name}' value='{$x_value}' required>";
                echo "</div>";

                echo "<div class='input-pair'>";
                echo "<label for='{$y_name}'>V{$i} (y):</label>";
                echo "<input type='number' step='any' name='{$y_name}' id='{$y_name}' value='{$y_value}' required>";
                echo "</div>";
            }
            ?>
        </div>
        <input type="submit" value="Рассчитать Площадь">
    </form>

    <?php
    // --- Логика PHP ---

    /**
     * Вычисляет площадь треугольника по координатам его вершин.
     * Используется формула площади многоугольника по координатам вершин (формула Гаусса).
     * @param float $Ax, $Ay Координаты первой вершины
     * @param float $Bx, $By Координаты второй вершины
     * @param float $Cx, $Cy Координаты третьей вершины
     * @return float Площадь треугольника
     */
    function CalculateTriangleArea($Ax, $Ay, $Bx, $By, $Cx, $Cy) {
        $area = 0.5 * abs($Ax * ($By - $Cy) + $Bx * ($Cy - $Ay) + $Cx * ($Ay - $By));
        return $area;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // --- Получение и очистка входных данных ---
        $V = [];
        for ($i = 1; $i <= 5; $i++) {
            // Использование floatval для гарантии, что это действительные числа
            $V[$i] = [
                    'x' => floatval($_POST["x{$i}"]),
                    'y' => floatval($_POST["y{$i}"])
            ];
        }

        // Выбираем вершину V1 (x1, y1) как общую для триангуляции:
        // Треугольники: V1-V2-V3, V1-V3-V4, V1-V4-V5

        // --- Расчет площади первого треугольника (V1, V2, V3) ---
        $S1 = CalculateTriangleArea(
                $V[1]['x'], $V[1]['y'], // V1
                $V[2]['x'], $V[2]['y'], // V2
                $V[3]['x'], $V[3]['y']  // V3
        );

        // --- Расчет площади второго треугольника (V1, V3, V4) ---
        $S2 = CalculateTriangleArea(
                $V[1]['x'], $V[1]['y'], // V1
                $V[3]['x'], $V[3]['y'], // V3
                $V[4]['x'], $V[4]['y']  // V4
        );

        // --- Расчет площади третьего треугольника (V1, V4, V5) ---
        $S3 = CalculateTriangleArea(
                $V[1]['x'], $V[1]['y'], // V1
                $V[4]['x'], $V[4]['y'], // V4
                $V[5]['x'], $V[5]['y']  // V5
        );

        // --- Суммирование площадей ---
        $S_total = $S1 + $S2 + $S3;

        // --- Вывод результатов ---
        echo "<div class='result'>";
        echo "<h3>Результаты Расчета:</h3>";
        echo "<p><strong>Площадь T1 (V1-V2-V3):</strong> " . number_format($S1, 4) . "</p>";
        echo "<p><strong>Площадь T2 (V1-V3-V4):</strong> " . number_format($S2, 4) . "</p>";
        echo "<p><strong>Площадь T3 (V1-V4-V5):</strong> " . number_format($S3, 4) . "</p>";
        echo "<p>Общая площадь пятиугольника ({T1} + S_{T2} + S_{T3}$): <strong>" . number_format($S_total, 4) . "</strong></p>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>