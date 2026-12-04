<?php

$num1 = 200; // Hardcoded 3-digit number
$num2 = 100; // Hardcoded 3-digit number

// 1. Arithmetic functions
function add($a, $b) { return $a + $b; }
function subtract($a, $b) { return $a - $b; }
function multiply($a, $b) { return $a * $b; }
function divide($a, $b) { return $a / $b; }

// 2. Check if Odd, Even, or Zero
function checkParity($n) {
    if ($n == 0) return "Zero";
    return ($n % 2 == 0) ? "Even" : "Odd";
}

// 3. Check if Prime (returns boolean true/false)
function isPrime($n) {
    if ($n <= 1 || floor($n) != $n) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

// 4. Display formatted output
function showResult($label, $val) {
    $parity = checkParity($val);
    $prime = isPrime($val) ? "Prime" : "Not Prime";
    echo "$label: $val - $parity - $prime\n";
}

showResult("Addition", add($num1, $num2));
showResult("Subtraction", subtract($num1, $num2));
showResult("Multiplication", multiply($num1, $num2));
showResult("Division", divide($num1, $num2));

?>