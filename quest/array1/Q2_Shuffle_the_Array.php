<?php

/**
 * https://leetcode.com/problems/shuffle-the-array/?envType=problem-list-v2&envId=dsa-linear-shoal-array-i
 */
class Solution
{

    /**
     * @param  Integer[]  $nums
     * @param  Integer  $n
     *
     * @return Integer[]
     */
    function shuffle($nums, $n)
    {
        $res = [];
        for ($i = 0; $i < $n; $i++) {
            $res[] = $nums[$i];
            $res[] = $nums[$i + $n];
        }

        return $res;
    }
}

print_r((new Solution)->shuffle([1, 2, 3, 4], 2));
