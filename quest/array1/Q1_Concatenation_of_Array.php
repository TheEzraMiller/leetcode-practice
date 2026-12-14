<?php

/**
 * https://leetcode.com/problems/concatenation-of-array/?envType=problem-list-v2&envId=dsa-linear-shoal-array-i
 */
class Solution
{

    /**
     * @param  Integer[]  $nums
     *
     * @return Integer[]
     */
    function getConcatenation($nums)
    {
        return array_merge($nums, $nums);
    }
}

print_r((new Solution)->getConcatenation([1, 2, 3]));
