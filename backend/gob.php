<?php

declare(strict_types=1);

function put(mixed $var)
{
    echo json_encode($var) . "\n";
}


function getInserPosition($array, $val)
{
    $high = count($array) - 1;
    $low = 0;


    while ($high >= $low) {
        $m = ($high + $low) / 2;

        if ($array[$m] > $val) {
            $high = $m - 1;
            continue;
        }

        if ($array[$m] < $val) {
            $low = $m + 1;
            continue;
        }

        return $m;
    }

    return $low;
}

function insertAtGivenPosition(array $array, int $val)
{
    // Find insert position using binary search
    $high = count($array) - 1;
    $low = 0;

    while ($high >= $low) {
        $m = ($high + $low) / 2;

        if ($array[$m] > $val) {
            $high = $m - 1;
            continue;
        }

        if ($array[$m] < $val) {
            $low = $m + 1;
            continue;
        }

        return $m;
    }

    $insertPos = $low;

    return array_merge(array_slice($array, 0, $insertPos), [$val], array_slice($array, $insertPos));
}



$arr = [4, 11, 16];

// put(insertAtGivenPosition($arr, 8));

put($_ENV["TEST"] ?? false);
