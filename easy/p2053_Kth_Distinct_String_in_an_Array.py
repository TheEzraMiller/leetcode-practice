# https://leetcode.com/problems/kth-distinct-string-in-an-array/description/?envType=daily-question&envId=2026-12-30
class Solution:
    def kthDistinct(self, arr: list[str], k: int) -> str:
        uniqueValues = {}

        for index, value in enumerate(arr):
            if value not in uniqueValues:
                uniqueValues[value] = 1
            else:
                uniqueValues[value] += 1

        # print(uniqueValues)

        a = 0
        for index, value in uniqueValues.items():
            # print(a, index, value)
            if value == 1:
                a += 1
            if a == k:
                return index

        return ""


print(Solution().kthDistinct(["d", "b", "c", "b", "c", "a"], 2))

print(Solution().kthDistinct(["aaa", "aa", "a"], 1))

print(Solution().kthDistinct(["a", "b", "a"], 3))
