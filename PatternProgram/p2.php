<?php

echo "expected output: \n";

echo "1\n";
echo "12\n";
echo "123\n";
echo "1234\n";
echo "12345\n";

echo "\n Actual output : \n";

// for($i = 1; $i <= 5; $i++){
//     for($j=1; $j <= $i; $j++){
//         echo "$j";
//     }
//     echo "\n";
// }

for($i=1;$i<=5;$i++){
    for($j=1;$j<=$i;$j++){
        echo $j;
    }
    echo "\n";
}

echo "=======================================";
echo "\n\nexpected output: \n";

echo "1\n";
echo "22\n";
echo "333\n";
echo "4444\n";
echo "555555\n";

echo "\n Actual output : \n";

// for($i = 1; $i <=5; $i++){
//     for($j=1; $j <= $i; $j++){
//         echo "$i";
//     }
//     echo "\n";
// }

for($i=1;$i<=5;$i++){
    for($j=1;$j<=$i;$j++){
        echo $i;
    }
    echo "\n";
}

echo "=======================================";
echo "\n\nexpected output: \n";

echo "1\n";
echo "22\n";
echo "333\n";
echo "4444\n";
echo "555555\n";

echo "\n Actual output : \n";

for($i = 1; $i <=5; $i++){
    for($j=1; $j <= $i; $j++){
        echo "$i";
    }
    echo "\n";
}


echo "=======================================";
echo "\n\nexpected output: \n";

echo "1\n";
echo "23\n";
echo "456\n";
echo "78910\n";

echo "\n Actual output : \n";

$cnt = 1;
for($i = 1; $i < 5; $i++){
    for($j=1; $j <= $i; $j++){
        echo "$cnt";
        $cnt++;
    }
    echo "\n";
}


echo "=======================================";
echo "\n\nexpected output: \n";

echo "4321\n";
echo "432\n";
echo "43\n";
echo "4\n";

echo "\n Actual output : \n";

for($i = 1; $i < 5; $i++){
    for($j=4; $j >= $i; $j--){
        echo "$j";
    }
    echo "\n";
}

echo "=======================================";
echo "\n\nexpected output: \n";

echo "1\n";
echo "01\n";
echo "101\n";
echo "1010\n";

echo "\n Actual output : \n";

$cnt = 1;
for($i = 1; $i < 5; $i++){
    
    for($j=1; $j <= $i; $j++) {
        if($cnt % 2 == 0) echo "0";
        else echo "1";
        $cnt++;
    }
    echo "\n";
}








