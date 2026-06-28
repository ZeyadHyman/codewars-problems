<?php
function sumIntervals($arr)
{
    usort($arr, function ($a, $b) {
        return $a[0] - $b[0];
    });

    $result = [];
    $currentInterval = $arr[0];
    for ($i = 1; $i < count($arr); $i++) {
        if ($currentInterval[1] >= $arr[$i][0]) {
            $currentInterval[1] = max($currentInterval[1], $arr[$i][1]);
        } else {
            $result[] = $currentInterval;
            $currentInterval = $arr[$i];
        }
    }
    $result[] = $currentInterval;

    $totalLength = 0;
    for ($i = 0; $i < count($result); $i++) {
        $totalLength += $result[$i][1] - $result[$i][0];
    };

    return $totalLength;
}

echo(sumIntervals([[1, 4], [7, 10], [3, 5]]));
