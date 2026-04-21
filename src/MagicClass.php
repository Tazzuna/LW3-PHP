<?php

namespace App;

class MagicClass
{
    public function __construct()
    {
        echo "__construct вызван<br>";
    }

    public function __destruct()
    {
        echo "__destruct вызван<br>";
    }

    public function __get($name)
    {
        echo "__get вызван: свойство '{$name}'<br>";
    }

    public function __set($name, $value)
    {
        echo "__set вызван: {$name} = {$value}<br>";
    }

    public function __call($name, $arguments)
    {
        echo "__call вызван: метод '{$name}'<br>";
    }

    public static function __callStatic($name, $arguments)
    {
        echo "__callStatic вызван: метод '{$name}'<br>";
    }

    public function __toString()
    {
        return "__toString вызван";
    }

    public function __invoke($x)
    {
        echo "__invoke вызван с аргументом: {$x}<br>";
    }
}
?>