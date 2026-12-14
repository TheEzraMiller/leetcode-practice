<?php

/**
 * https://leetcode.com/problems/max-consecutive-ones/?envType=problem-list-v2&envId=dsa-linear-shoal-array-i
 */
class Solution
{

    /**
     * @param  Integer[]  $nums
     *
     * @return Integer
     */
    function findMaxConsecutiveOnes($nums)
    {
        $maxCount = 0;
        $currentCount = 0;
        foreach ($nums as $num) {
            if ($num === 1) {
                $currentCount++;
            } else {
                $maxCount = max($currentCount, $maxCount);
                $currentCount = 0;
            }
        }
        $maxCount = max($currentCount, $maxCount);

        return $maxCount;
    }
}

print_r((new Solution)->findMaxConsecutiveOnes([1, 1, 0, 1, 1, 1]));
