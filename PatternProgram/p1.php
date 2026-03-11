<?php

echo "expected output: \n";

echo "*\n";
echo "**\n";
echo "***\n";
echo "****\n";
echo "*****\n";

echo "\n Actual output : \n";

// for($i = 0; $i <5; $i++){
//     for($j = 0; $j <= $i; $j++){
//         echo "*";
//     }
//     echo "\n";
// }

for($i = 0; $i < 5; $i++){
    for($j = 0; $j <= $i; $j++){
        echo "*";
    }
    echo "\n";
}

echo "\n\nexpected output: \n";

echo "*****\n";
echo "****\n";
echo "***\n";
echo "**\n";
echo "*\n";

echo "\n Actual output : \n";

// for($i = 5; $i > 0; $i--){
//     for($j = 0; $j < $i; $j++){
//         echo "*";
//     }
//     echo "\n";
// }

for($i = 0; $i < 5; $i++){
    for($j = 5; $j > $i; $j--){
        echo "*";
    }
    echo "\n";
}

echo "\n\n expected output: \n";

echo "   *\n";
echo "  * *\n";
echo " * * *\n";
echo "* * * *\n";

echo "Actual output: \n";
// for($i = 1; $i <= 5; $i++){
//     for($j = $i; $j < 5; $j++){
//         echo " ";
//     }

//     for($k = 1; $k <= $i; $k++){
//         echo " *";
//     }
//     echo "\n";
// }

for($i = 0; $i < 4; $i++){
    for($j = 4; $j > $i; $j--){
        echo " ";
    }
    for($k=0; $k <= $i; $k++){
        echo " *";
    }
    echo "\n";
}

echo "\n\n expected output: \n";

echo "* * * *\n";
echo " * * *\n";
echo "  * *\n";
echo "   *\n";

echo "Actual output: \n";
// for($i = 1; $i <= 5; $i++){
//     for($j = 1; $j <= $i; $j++){
//         echo " ";
//     }

//     for($k = $i; $k <= 5; $k++){
//         echo " *";
//     }
//     echo "\n";
// }

for($i = 0; $i < 4; $i++){
    for($j = 0; $j < $i; $j++){
        echo " ";
    }
    for($k=4; $k > $i; $k--){
        echo " *";
    }
    echo "\n";
}


echo "\n\n expected output: \n";

echo "*      *\n";
echo "**    **\n";
echo "***  ***\n";
echo "********\n";
echo "********\n";
echo "***  ***\n";
echo "**    **\n";
echo "*      *\n";

echo "Actual output: \n";

$row = 10;
$space  = $row - 2;
$middle = ($row / 2);
$space2 = $row - 2;

for($i = 0; $i <= $row; $i++){
    if($i < $middle){
        for($j = 0; $j<= $i; $j++){
            echo "*";
        }
        for($s = 0; $s < $space; $s++){
            echo " ";
        }
        $space = $space - 2;
        for($j = 0; $j<= $i; $j++){
            echo "*";
        }
    }
    if($i == $middle){
        for($j = 0; $j <$row; $j++){
            echo "*";
        }
    }
    if($i > $middle){
        for($j = $i; $j < $row; $j++){
            echo "*";
        }
        for($s = $row; $s > $space2; $s--){
            echo " ";
        }
        $space2 = $space2 - 2;
        for($j = $i; $j < $row; $j++){
            echo "*";
        }
    }
    echo "\n";
}




