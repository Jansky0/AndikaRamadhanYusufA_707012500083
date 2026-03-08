<?php
$n = $_GET['n'] ?? 0;

function isPrime($x) {
    if ($x < 2) return false;
    for ($i = 2; $i * $i <= $x; $i++) {
        if ($x % $i == 0) return false;
    }
    return true;
}

function countDivisors($num) {
    $count = 0;
    for ($i = 1; $i * $i <= $num; $i++) {
        if ($num % $i == 0) {
            $count += ($i * $i == $num) ? 1 : 2;
        }
    }
    return $count;
}

$bestPrime = 0;
$maxDiv = 0;

for ($p = 2; $p * $p <= $n; $p++) {
    if ($n % $p == 0 && isPrime($p)) {
        $totalEggs = $n * $p;
        $divCount = countDivisors($totalEggs);

        if ($divCount > $maxDiv) {
            $maxDiv = $divCount;
            $bestPrime = $p;
        }
    }
}

if ($bestPrime == 0 && isPrime($n)) {
    $bestPrime = $n;
}

echo $bestPrime;
?>