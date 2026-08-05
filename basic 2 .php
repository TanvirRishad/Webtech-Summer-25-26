<?php

// 1. Simple Interest

echo "<b>1. Simple Interest</b><br>";

$principal = 5000;
$rate = 5;
$time = 2;

$simpleInterest = ($principal * $rate * $time) / 100;

echo "Principal = $principal<br>";
echo "Rate = $rate%<br>";
echo "Time = $time years<br>";
echo "Simple Interest = $simpleInterest<br><br>";


// 2. Check Prime Number

echo "<b>2. Prime Number Check</b><br>";

$number = 17;
$isPrime = true;

if ($number <= 1) {
    $isPrime = false;
} else {
    for ($i = 2; $i < $number; $i++) {
        if ($number % $i == 0) {
            $isPrime = false;
            break;
        }
    }
}

if ($isPrime) {
    echo "$number is a Prime Number<br><br>";
} else {
    echo "$number is Not a Prime Number<br><br>";
}


// 3. Factorial of a Number

echo "<b>3. Factorial</b><br>";

$n = 5;
$factorial = 1;

for ($i = 1; $i <= $n; $i++) {
    $factorial = $factorial * $i;
}

echo "Number = $n<br>";
echo "Factorial = $factorial<br><br>";


// 4. Sum and Average of Array Elements

echo "<b>4. Sum and Average of Array</b><br>";

$array = array(10, 20, 30, 40, 50);

$sum = 0;

foreach ($array as $value) {
    $sum = $sum + $value;
}

$average = $sum / count($array);

echo "Array Elements: ";

foreach ($array as $value) {
    echo "$value ";
}

echo "<br>";
echo "Sum = $sum<br>";
echo "Average = $average<br><br>";


// 5. Number Pattern

echo "<b>5. Number Pattern</b><br>";

for ($i = 1; $i <= 4; $i++) {

    for ($j = 1; $j <= $i; $j++) {
        echo "$i ";
    }

    echo "<br>";
}

?>