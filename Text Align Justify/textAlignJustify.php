<?php

function longest($str1, $str2)
{
    $str1UniqueChars = array_unique(str_split($str1));
    $result = join("", $str1UniqueChars);

    for ($i = 0; $i < strlen($str2); $i++) {
        if (strpos($result, $str2[$i]) === false) {
            $result .= $str2[$i];
        }
    }

    $result = str_split($result);
    sort($result);
    $result = join("", $result);

    echo $result;
}

$a = "xyaabbbccccdefww";
$b = "xxxxyyyyabklmopq";
longest($a, $b); // Outputs "abcdefklmopqwxy"
