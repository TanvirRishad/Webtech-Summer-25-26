<?php

echo "========== 1. Rectangle Area & Perimeter ==========\n";

$length = 10;
$width = 5;

$area = $length * $width;
$perimeter = 2 * ($length + $width);

echo "Length = $length\n";
echo "Width = $width\n";
echo "Area = $area\n";
echo "Perimeter = $perimeter\n\n";


echo "========== 2. VAT Calculation ==========\n";

$amount = 2000;
$vat = $amount * 0.15;

echo "Amount = $amount\n";
echo "VAT (15%) = $vat\n\n";


echo "========== 3. Odd or Even ==========\n";

$number = 17;

if ($number % 2 == 0) {
    echo "$number is Even\n\n";
} else {
    echo "$number is Odd\n\n";
}


echo "========== 4. Largest of Three Numbers ==========\n";

$a = 15;
$b = 25;
$c = 20;

if ($a >= $b && $a >= $c) {
    echo "Largest Number = $a\n\n";
}
elseif ($b >= $a && $b >= $c) {
    echo "Largest Number = $b\n\n";
}
else {
    echo "Largest Number = $c\n\n";
}


echo "========== 5. Odd Numbers Between 10 and 100 ==========\n";

for ($i = 10; $i <= 100; $i++) {
    if ($i % 2 != 0) {
        echo $i . " ";
    }
}
echo "\n\n";


echo "========== 6. Search an Element in an Array ==========\n";

$array = array(10, 20, 30, 40, 50);
$search = 30;
$found = false;

foreach ($array as $value) {
    if ($value == $search) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "$search Found in the array.\n\n";
} else {
    echo "$search Not Found in the array.\n\n";
}


echo "========== 7(a). Star Pattern ==========\n";

for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "\n";
}

echo "\n";


echo "========== 7(b). Number Pattern ==========\n";

for ($i = 3; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "\n";
}

echo "\n";


echo "========== 7(c). Alphabet Pattern ==========\n";

$ch = 'A';

for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $ch . " ";
        $ch++;
    }
    echo "\n";
}

?>