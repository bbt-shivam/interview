<?php

echo "Input: [22,44,12,12,88,11,55] \n";

$arr = [22,44,12,12,88,11,55];

echo "\n=========================================";
echo "\n -> Find duplicate elements in array: \n";

$duplicateElems = [];

// for($i = 0; $i <count($arr); $i++){
    
//     for($j = $i + 1; $j < count($arr); $j++) {
//         if($arr[$i] == $arr[$j] && !in_array($arr[$i], $duplicateElems))
//             $duplicateElems[] = $arr[$i];
//     }
// }

for($i = 0; $i < count($arr); $i++){
    for($j = $i+1; $j < count($arr); $j++){
        if($arr[$i] == $arr[$j] && !in_array($arr[$i], $duplicateElems)){
            $duplicateElems[] = $arr[$i];
        }
    }
}

echo "Output: ";
print_r($duplicateElems);

echo "\n=========================================";
echo "\n -> Remove duplicates from array: \n";

$resultArr = [];

for($i = 0; $i < count($arr); $i++){
    if(!in_array($arr[$i], $resultArr))
        $resultArr[] = $arr[$i];
}

print_r($resultArr);

echo "\n=========================================";
echo "\n -> Reverse an array: \n";

$resultArr = [];

for($i = count($arr) - 1; $i >= 0; $i--){
    $resultArr[] = $arr[$i];
}

echo "Array Reversed : ";
print_r($resultArr);

echo "\n=========================================";
echo "\n -> Sort array without using sort(): \n";

$arraySort = $arr;
for($i = 0; $i < count($arraySort) - 1; $i++){
    for($j = 0; $j < count($arraySort) - $i - 1; $j++){
        if($arraySort[$j] > $arraySort[$j + 1]){
            $tmp = $arraySort[$j];
            $arraySort[$j] = $arraySort[$j + 1];
            $arraySort[$j + 1] = $tmp;
        }
    }
}

echo "Sorted Array : ";
print_r($arraySort);