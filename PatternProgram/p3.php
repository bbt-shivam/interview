<?php

echo "ASCII value of A is " . ord('A') . " and value of a is " . ord('a');


echo " \nexpected output: \n";

echo "A\n";
echo "AB\n";
echo "ABC\n";
echo "ABCD\n";
echo "ABCDE\n";

echo "\n Actual output : \n";

for($i = 65; $i <= 69; $i++){
    for($j=65; $j <= $i; $j++){
        echo chr($j);
    }
    echo "\n";
}

echo "=======================================";
echo "\n\nexpected output: \n";

echo "A\n";
echo "BB\n";
echo "CCC\n";
echo "DDDD\n";
echo "EEEEE\n";

echo "\n Actual output : \n";


for($i = 65; $i <= 69; $i++){
    for($j=$i; $j >= 65; $j--){
        echo chr($j);
    }
    echo "\n";
}