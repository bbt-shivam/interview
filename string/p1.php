<?php

echo "\n=========================================";
echo "\n -> Reverse a string: \n";

$str = "shivam";
echo "Input : $str";

$rev = "";
for($i = strlen($str) - 1; $i >= 0; $i--){
    $rev .= $str[$i];
}

echo "\nOutput: $rev";

echo "\n=========================================";
echo "\n -> Check palindrome string: \n";

$str = "shivam";
$str2 = "oyo";
echo "Inputs : $str, $str2";

$rev = "";
for($i = strlen($str) - 1; $i >= 0; $i--){
    $rev .= $str[$i];
}

if($rev == $str) echo "\n'$str' is pelindrom";
else echo "\n'$str' is not pelindrom";

$rev = "";
for($i = strlen($str2) - 1; $i >= 0; $i--){
    $rev .= $str2[$i];
}

if($rev == $str2) echo "\n'$str2' is pelindrom";
else echo "\n'$str2' is not pelindrom";

echo "\n";


echo "\n=========================================";
echo "\n -> Count number of characters in string: \n";
$str = "Shivam";
echo "\nInput: $str\n";

// $count = strlen($str);
$count = 0;
for($i = 0; isset($str[$i]); $i++){
    $count++;
}

echo "Total chars in string is $count";
echo "\n";

echo "\n=========================================";
echo "\n -> Count vowels and consonants: \n";
$str = "Shivam";
echo "\nInput: $str\n";

$str = strtolower($str);

$vowel = 0;
$consonents = 0;

for($i = 0; isset($str[$i]); $i++){
    $chr = $str[$i];
    if($chr >= 'a' && $chr <= 'z'){
        if($chr == 'a' || $chr == 'e' || $chr == 'i' || $chr == 'o' || $chr == 'u')
            $vowel++;
        else
            $consonents++;
    }
}

echo "\n Vowels: $vowel";
echo "\n Consonent: $consonents";
echo "\n";

echo "\n=========================================";
echo "\n -> Find the the position of first occurence on duplicate char: \n";
$str = "abcdcef";
echo "\nInput: $str\n";

$elemArray = [];
for($i = 0;isset($str[$i]); $i++){
    if(!in_array($str[$i],$elemArray)){
        $elemArray[$i + 1] = $str[$i];
    } else {
        echo "The first duplicate elem is $str[$i] at position ". array_search($str[$i], $elemArray) . "\n";
        break;
    }
}
