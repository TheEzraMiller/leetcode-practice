import unittest
from p0125_valid_palindrome import Solution


class TestValidPalindrome(unittest.TestCase):

    def test_example_1(self):
        solution = Solution()

        self.assertEqual(
            solution.isPalindrome("A man, a plan, a canal: Panama"),
            True
        )

    def test_example_2(self):
        solution = Solution()

        self.assertEqual(
            solution.isPalindrome("race a car"),
            False
        )

    def test_example_3(self):
        solution = Solution()

        self.assertEqual(
            solution.isPalindrome(""),
            True
        )

    def test_example_4(self):
        solution = Solution()
        self.assertEqual(
            solution.isPalindrome("a."),
            True
        )

    def test_example_5(self):
        self.assertEqual(
            Solution().isPalindrome(" "),
            True
        )
    def test_example_6(self):
        self.assertEqual(
            Solution().isPalindrome("0P"),
            False
        )


if __name__ == "__main__":
    unittest.main()
