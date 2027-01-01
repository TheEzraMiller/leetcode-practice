# https://leetcode.com/problems/first-bad-version/?envType=daily-question&envId=2027-01-01
# The isBadVersion API is already defined for you.
# def isBadVersion(version: int) -> bool:

class Solution:
    def firstBadVersion(self, n: int) -> int:
        return self.checkVersionRange(1, n + 1)

    def checkVersionRange(self, start: int, end: int) -> bool:
        if start == end:
            return start
        # print('checkVersionRange', start, end)
        middle = (start + end) // 2
        if isBadVersion(middle):  # this bad, so this or earlier (if earlier left)
            if end - start != 1:
                return self.checkVersionRange(start, middle)
            else:
                return middle
        else:  # later than this
            return self.checkVersionRange(middle + 1, end)


def isBadVersion(n: int) -> bool:
    if n >= 1702766719:
        # if n >= 2:
        return True
    else:
        return False


# print(Solution().firstBadVersion(2))
print(Solution().firstBadVersion(2126753390))
