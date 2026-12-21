# https://leetcode.com/problems/can-make-arithmetic-progression-from-sequence/submissions/2222110079/?envType=problem-list-v2&envId=maths-m1-arithmetic-basic-reasoning
class Solution(object):
    def canMakeArithmeticProgression(self, arr):
        arr=sorted(arr)

        # print(arr)

        diff = arr[0] - arr[1]
        length = len(arr)

        # print(diff)
        # print(length)

        for i in range(1, length - 1):
            # print('____')
            # print(i)
            # print(arr[i] - arr[i + 1])
            if arr[i] - arr[i + 1] != diff:
                return False
        return True
        """
        :type arr: List[int]
        :rtype: bool
        """

print(Solution().canMakeArithmeticProgression([1,2,4])) # false
print(Solution().canMakeArithmeticProgression([3,5,1])) # true