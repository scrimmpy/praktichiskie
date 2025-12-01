<?php
// Гравитационная постоянная G. Используем стандартный float.
$G = 6.7 * pow(10, -8);

// Коэффициент для перевода километров в сантиметры
$KM_TO_CM = 100000;

// 1. Данные Венеры
$mv = 4.86 * pow(10, 27);    // Масса Венеры в г (standard float)
$rv_km = 6175;               // Радиус Венеры в км
$rv_cm = $rv_km * $KM_TO_CM; // Радиус Венеры в см (standard float)

// 2. Данные Сатурна
$ms = 5.68 * pow(10, 29);    // Масса Сатурна в г (standard float)
$rs_km = 57750;              // Радиус Сатурна в км
$rs_cm = $rs_km * $KM_TO_CM; // Радиус Сатурна в см (standard float)

function calculateGravity($G, $mass, $radius) {
    return ($G * $mass) / pow($radius, 2);
}

// Вычисления
$g_venus = calculateGravity($G, $mv, $rv_cm);
$g_saturn = calculateGravity($G, $ms, $rs_cm);

echo "=== Сравнение ускорения свободного падения (Стандартный float) ===\n";
echo "1. Ускорение на Венере (gV): " . number_format($g_venus, 2) . " см/сек^2\n";
echo "2. Ускорение на Сатурне (gS): " . number_format($g_saturn, 2) . " см/сек^2\n";
echo "------------------------------------------------\n";

// Сравнение
if ($g_venus > $g_saturn) {
    echo "Планета с наибольшим ускорением: Венера.\n";
} else {
    echo "Планета с наибольшим ускорением: Сатурн.\n";
}
?>