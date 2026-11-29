/**
 * https://leetcode.com/problems/contains-duplicate/submissions/2206006255/
 *
 * @param nums
 */
export default function containsDuplicate(nums: number[]): boolean {

    nums.sort((a, b) => a - b)

    const len = nums.length
    for (let i = 0; i < len - 1; i++) {
        if (nums[i] === nums[i + 1]) {
            return true
        }
    }
    return false
}
