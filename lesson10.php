<?php
function hanoi($n, $from, $to, $via, &$towers)
{
    if ($n == 1) {
        echo "{$from} から {$to} に移動\n";
        $disk = array_pop($towers[$from]);
        array_push($towers[$to], $disk);
    } else {
        hanoi($n - 1, $from, $via, $to, $towers);

        echo "{$from} から {$to} に移動 \n";
        $disk = array_pop($towers[$from]);
        array_push($towers[$to], $disk);

        hanoi($n - 1, $via, $to, $from, $towers);
    }
}

$towers = [
    'A' => [3, 2, 1],
    'B' => [],
    'C' => []    
];

echo "■実行前\n";
print_r($towers);
echo "\n";

hanoi(3, 'A', 'C', 'B', $towers);

echo "\n■実行後\n";
print_r($towers);
?>