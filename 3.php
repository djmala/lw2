<?php
$arr = [1,4,6,7];

for ($i = 0; $i < count($arr); $i++) {
    echo "$i = $arr[$i] ";
}

$last = $arr[count($arr) - 1];

for ($i = count($arr) - 1; $i > 0; $i--) {
    $arr[$i] = $arr[$i - 1];
}

echo "" . PHP_EOL;
$arr[0] = $last;

for ($i = 0; $i < count($arr); $i++) {
    echo "$i = $arr[$i] ";
}
?>