<?php

require 'vendor/autoload.php';

use App\MagicClass;

echo "<h3>Демонстрация магических методов PHP</h3>";

echo "<strong>1. __construct:</strong><br>";
$obj = new MagicClass();
echo "<br>";

echo "<strong>2. __set и __get:</strong><br>";
$obj->nonExistentProperty = "Hello";
echo "Попытка прочитать: " . $obj->nonExistentProperty . "<br><br>";

echo "<strong>3. __call:</strong><br>";
$obj->someMethod();
echo "<br>";

echo "<strong>4. __callStatic:</strong><br>";
MagicClass::staticMethod();
echo "<br>";

echo "<strong>5. __toString:</strong><br>";
echo $obj . "<br><br>";

echo "<strong>6. __invoke:</strong><br>";
$obj(42);
echo "<br>";

echo "<strong>7. __destruct:</strong> (в конце скрипта)<br>";

echo "<hr>";
echo "<h3>9. Реализуем геометрию в ООП</h3>";

use App\Point;
use App\Vector;

// a. Точка с произвольными координатами T1
$t1 = new Point(3, 4);
echo "a) Точка T1: ({$t1->x}, {$t1->y})<br>";

// b. Произвольный вектор V1
$v1 = new Vector(2, 3);
echo "b) Вектор V1: ({$v1->x}, {$v1->y})<br>";

// c. Нулевой вектор V2
$v2 = new Vector(0, 0);
echo "c) Нулевой вектор V2: ({$v2->x}, {$v2->y})<br>";

// d. Вектор V3, перпендикулярный V1
$v3 = new Vector(3, -2); // 2*3 + 3*(-2) = 0
echo "d) Вектор V3 (перпендикулярный V1): ({$v3->x}, {$v3->y})<br><br>";

// 4. Длина каждого вектора
echo "4) Длины векторов:<br>";
echo "   |V1| = " . $v1->length() . "<br>";
echo "   |V2| = " . $v2->length() . "<br>";
echo "   |V3| = " . $v3->length() . "<br><br>";

// 5. Проверка перпендикулярности V1 и V3
echo "5) Проверка перпендикулярности V1 и V3:<br>";
if ($v1->isPerpendicular($v3)) {
    echo "V1 и V3 перпендикулярны<br>";
} else {
    echo "V1 и V3 не перпендикулярны<br>";
}
echo "<br>";

// 6. Перенос точки T1 на вектор V1
echo "6) Перенос точки T1 на вектор V1:<br>";
echo "   До переноса: T1 = ({$t1->x}, {$t1->y})<br>";
$t1->moveX($v1->x);
$t1->moveY($v1->y);
echo "   После переноса: T1 = ({$t1->x}, {$t1->y})<br>";