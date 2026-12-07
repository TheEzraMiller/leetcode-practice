"""
#125 - Valid Palindrome
Difficulty: Easy
https://leetcode.com/problems/valid-palindrome/
"""


class Solution:

    ALPHANUM = "abcdefghijklmnopqrstuvwxyz0123456789"

    def isPalindrome(self, s: str) -> bool:
        s = s.lower()

        end_char_index = len(s)
        matched = True

        for i, _ in enumerate(s):
            if matched:
                end_char_index = self.get_next_end_index(end_char_index, s)

            if i > end_char_index:
                break
            if s[i] in self.ALPHANUM:
                matched = True
                if s[i] == s[end_char_index]:
                    pass
                else:
                    return False
            else:
                matched = False
        return True

    def get_next_end_index(self, end_char_index: int, s: str) -> int:
        end_char_index -= 1
        while end_char_index > 0 and s[end_char_index] not in self.ALPHANUM:
            end_char_index -= 1
        return end_char_index
