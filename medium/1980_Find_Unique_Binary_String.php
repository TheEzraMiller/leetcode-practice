<?php

/**
 * https://leetcode.com/problems/find-unique-binary-string/description/
 */
class Solution
{

    /**
     * @param  String[]  $nums
     *
     * @return String
     */
    function findDifferentBinaryString($nums): string
    {
        sort($nums);
        $n = count($nums);

        // Find largest binary value based on length
        $maxBinary = '';
        for ($i = 0; $i < $n; $i++) {
            $maxBinary .= '1';
        }
        $maxDecimal = bindec($maxBinary);

        // within the full range find first missing
        for ($i = 0; $i <= $maxDecimal; $i++) {
            $binaryValue = sprintf("%'.0".$n."d", decbin($i));
            if (! in_array($binaryValue, $nums)) {
                return $binaryValue;
            }
        }

        return ''; // No results
    }
}

$nums = ["0"];
print_r([
    '$nums' => $nums,
    'result' => (new Solution())->findDifferentBinaryString($nums),
]);

$nums = ["01", "10"];
print_r([
    '$nums' => $nums,
    'result' => (new Solution())->findDifferentBinaryString($nums),
]);

$nums = ["00", "01"];
print_r([
    '$nums' => $nums,
    'result' => (new Solution())->findDifferentBinaryString($nums),
]);

$nums = ["111", "011", "001"];
print_r([
    '$nums' => $nums,
    'result' => (new Solution())->findDifferentBinaryString($nums),
]);
