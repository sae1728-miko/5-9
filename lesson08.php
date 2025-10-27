<?php
function binarySearch($arr, $target, &$count) {
    $low = 0;
    $high = count($arr) - 1;

        while ($low <= $high) {
        $count++;
        $mid = intdiv($low + $high, 2);

        if ($arr[$mid] == $target) {
            return $mid;
        } elseif ($arr[$mid] < $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return -1;
}

$original = [2, 9, 7, 5, 8, 1, 3, 4, 6];

$sorted = $original;
sort($sorted);

$target = 4;

$count = 0;
$indexInSorted = binarySearch($sorted, $target, $count);

if ($indexInSorted !== -1) {
    $originalIndex = array_search($target, $original);
    echo "要素 {$target} は元の配列のインデックス {$originalIndex} に見つかりました\n";
    echo "探索回数: {$count}\n";
} else {
    echo "要素 {$target} は見つかりませんでした\n";
}



