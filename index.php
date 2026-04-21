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