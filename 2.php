<?php
$arr = [
    [2], [4], [5],
    [6], [7], [8],
    [9], [10], [11]
];

$num = 0;

for ($i = 0; $i < count($arr); $i++) {
    for ($j = 0; $j < count($arr[$i]); $j++) {
        if ($arr[$i][$j] > $num) {
            $num = $arr[$i][$j];
        }
    }
}

echo $num;
?>