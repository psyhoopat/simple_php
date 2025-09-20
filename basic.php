<?php

echo '<a href="/simple_php/index.php">Перейти в index.php</a><br/>';

/** Базовые знания ЯП php */

/**
 * Это многострочный
 * комментарий
 */

/**
 * Переменные и его типы:
 * - строка (string)
 * - число (int)
 * - с плавающей точкой, ибо дробное число (float)
 * - булевы значения true или false (bool)
 * - массивы данных или структура данных (array)
 * ниже примеры
 */

$str = 'string';
$number = 1;
$bool = true;
$fl = 4.2;
$arr = [true, false, 43, 'str', 4.3, [true, false, 4.9]]; 

/**
 * Базовые функции php
 */

echo $str.': вывод на экран <h1>Можно писать теги</h1> <br/>'; /** string: вывод на экран Можно писать теги */
print("Второй способ вывода данных $fl"); /** Второй способ вывода данных */

$upper = strtoupper($str); /** Аналог strtolower в нижнем регистре */
echo $upper.': в верхнем регистре  <br/>';

echo 'Вывести массив: '.$arr[0].'<br/>'; /** Вывести массив: true */
echo 'Будет: '.$arr[5][2].'<br/>'; /** Будет: 4.9 */

/**
 * Массив с ключами
 */
$keys = [
    "name" => "misha",
    "info" => [
        "age" => 19
    ]  
];

echo 'Name: '.$keys['name'].', age '.$keys['info']['age'].'<br/>'; /** Name: misha, age 19 */

/**
 * Как создать функцию
 * function имя(аргумент) { алгоритм }
 */

function add($a, $b) {
    $result = $a + $b;
    return $result; // обязательно, чтобы вернул результат
}

$sum = add(5, 5);
echo 'Sum: '.$sum.'<br/>'; /** Sum: 10 */

function trala() { return 'tralalelo tralala <br/>'; }

echo trala(); /** tralalelo tralala */

/**
 * Логические операции
 **/

$a = true || false; /** Правда или ложь будет правда */
$b = 0 && 1; /** Аналог true, false. Здесь ложь и правда будет ложь */
$c = 5 > 10; /** Будет ложь */
$d = 1 < 10; /** Будет правда */

/**
 * Условия
 * if(true или false) {
 *   действия   
 * }
 */

if(true) {
    echo 'Будет работать <br/>';
}

if(false) {
    echo 'не будет работать <br/>';
} else if (true && true) {
    echo 'Дополнительная проверка, но этот сработает <br/>';
} else if (true || true) {
    echo 'Так можно до бесконечности <br/>';
} else {
    echo 'если ни одно условие не сработает то тогда этот в любом случае сработает <br/>';
}

if(1 < 10) {
    echo 'Будет работать <br/>';
}

/**
 * циклы
 */

$array = [1,2,3,4,5];

foreach ($array as $item) {
    echo $item.', '; /** 1, 2, 3, 4, 5, */
}

for ($i = 1; $i <= 10; $i++) {
    echo $i; /** 12345678910 */
}


/**
 * Как подключить файлы
 */

require_once 'lib/file.php';

/**
 * Обработчик ошибок try catch
 */

try {
    /** Твой основной алгоритм */
    $error = true;
    if (true == $error) {
        /** Например, произошла ошибка, мы можем пробросить через catch */
        throw new Error("ошибка 1234");
    }
    
    echo '<br/> код сработал без ошибок';
} catch (Error $e) {
    /** Если произошла ошибка, то сработает этот блок */
    echo "<br/> завершает работу, ошибка: ".$e->getMessage().'<br/>'; /** завершает работу, ошибка: ошибка 1234 */
    //exit(); - завершаем работу если надо
}

/**
 * ООП - объектно ориентированное программирования
 */

class some {
    private static int $speed = 5;
    
    public function output(): string
    {
        return "Speed: ".self::$speed.'<br/>';
    }
}

$object = new some();
echo $object->output(); // Speed: 5