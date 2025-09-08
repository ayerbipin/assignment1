<?php

echo "<h2>(a) Arithmetic Operators</h2>";
$num1 = 20;
$num2 = 6;

echo "Number 1 = $num1 <br>";
echo "Number 2 = $num2 <br>";
echo "Sum = " . ($num1 + $num2) . "<br>";
echo "Difference = " . ($num1 - $num2) . "<br>";
echo "Product = " . ($num1 * $num2) . "<br>";
echo "Division = " . ($num1 / $num2) . "<br>";
echo "Modulus = " . ($num1 % $num2) . "<br><br>";


echo "<h2>(b) Assignment Operators</h2>";
$x = 10;
echo "Initial value of x = $x <br>";

$x += 5;   
echo "After x += 5 : $x <br>";

$x -= 3;   
echo "After x -= 3 : $x <br>";

$x *= 4;   
echo "After x *= 4 : $x <br>";

$x /= 2;   
echo "After x /= 2 : $x <br>";

$x %= 3;   
echo "After x %= 3 : $x <br><br>";


echo "<h2>(c) Logical Operators</h2>";
$number = 48;
echo "Number = $number <br>";


if ($number >= 1 && $number <= 100 && $number % 2 == 0) {
    echo "The number $number is between 1 and 100 AND even.<br>";
} else {
    echo "The number $number does not satisfy the condition.<br>";
}


if ($number < 1 || $number > 100) {
    echo "$number is outside the range 1 to 100.<br>";
} else {
    echo "$number is inside the range 1 to 100.<br>";
}


if (!($number % 2)) {
    echo "$number is even (checked using NOT).<br>";
} else {
    echo "$number is odd.<br>";
}
?>
