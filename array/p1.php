<?php

echo "Input: [22,44,12,12,88,11,55] \n";

$arr = [22,44,12,12,88,11,55];

echo "\n -> Find the largest element in an array: \n";

$max = PHP_INT_MIN;
for($i = 0; $i < count($arr); $i++){
    if($max < $arr[$i]) $max = $arr[$i];
}
echo "Output: $max";

echo "\n========================================";

echo "\n\n -> Find the smallest element: \n";
$min = $arr[0];
for($i = 0; $i < count($arr); $i++){
    if($min > $arr[$i]) $min = $arr[$i];
}
echo "Output: $min";

echo "\n========================================";

echo "\n\n -> Find 2nd largest element:\n";

// $max = PHP_INT_MIN;
// $secondMax = PHP_INT_MIN;
// for($i = 0; $i < count($arr); $i++){
//     if($max < $arr[$i]) {
//         $secondMax = $max;
//         $max = $arr[$i];
//     } else if($arr[$i] != $max && $arr[$i] > $secondMax){
//         $secondMax = $arr[$i];
//     }
// }

$max = PHP_INT_MIN;
$secondMax = PHP_INT_MIN;
for($i = 0; $i < count($arr); $i++){
    if($max < $arr[$i]){
        $secondMax = $max;
        $max = $arr[$i];
    } else if($arr[$i] != $max && $arr[$i] > $secondMax){
        $secondMax = $arr[$i];
    }
}
echo "Output: $secondMax";

echo "\n========================================";

echo "\n\n -> Find 2nd smallest element:\n";

$min = PHP_INT_MAX;
$secondMin = PHP_INT_MAX;
for($i = 0; $i < count($arr); $i++){
    if($min > $arr[$i]) {
        $secondMin = $min;
        $min = $arr[$i];
    } else if($arr[$i] != $min && $arr[$i] < $secondMin){
        $secondMin = $arr[$i];
    }
}
echo "Output: $secondMin";

echo "\n========================================";

echo "\n\n -> Find sum of array elements:\n";
$sum = 0;
foreach($arr as $a){
    $sum += $a;
}
echo "Output: $sum";

echo "\n========================================\n";

echo "\n\n -> Find average of array:\n";
$sum = 0;
foreach($arr as $a){
    $sum += $a;
}

$avg = round($sum / count($arr),2);
echo "Output: $avg";

echo "\n========================================\n";

echo "\n\n -> Find average of array:\n";



