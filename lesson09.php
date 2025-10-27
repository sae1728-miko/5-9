<?php

$a = 1116;
$b = 708;

$origA = $a;
$origB = $b;

while ($b != 0) {
    $r = $a % $b;
    echo $r . "\n";
    $a = $b;
    $b = $r;
}

echo $origA . "と" . $origB . "の最大公約数は" . $a . "\n";
?>
