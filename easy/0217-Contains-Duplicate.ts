export default function containsDuplicate(nums: number[]): boolean {
    const len = nums.length
    for (let i = 0; i < len - 1; i++) {
        for (let j = i + 1; j < len; j++) {
            if (i === j) { // same index - ignore
                continue
            }
            if (nums[i] === nums[j]) {
                return true
            }
        }
    }
    return false
}
