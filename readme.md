# LeetCode Practice

## Progress

| Date       | Language   | Problem                                                                                                | Difficulty | Topics practised                                                             | Time       | Space | Assistance  |
|------------|------------|--------------------------------------------------------------------------------------------------------|------------|------------------------------------------------------------------------------|------------|-------|-------------|
| 2026-11-26 | PHP        | [#1 Two Sum](https://leetcode.com/problems/two-sum/)                                                   | Easy       | Arrays, Hash tables, Complexity analysis                                     | O(n)       | O(n)  | Hints       |
| 2026-11-27 | TypeScript | [#15 3Sum](https://leetcode.com/problems/3sum/)                                                        | Medium     | Arrays, Hash tables, Sorting, Two pointers, Deduplication, Automated testing | O(n²)      | O(n)  | Guided      |
| 2026-11-29 | TypeScript | [#217 Contains Duplicate](https://leetcode.com/problems/contains-duplicate/)                           | Easy       | Arrays, Sorting, Early return, Complexity analysis, Automated testing        | O(n log n) | O(n)  | Independent |
| 2026-11-29 | TypeScript | [#20 Valid Parentheses](https://leetcode.com/problems/valid-parentheses/)                              | Easy       | Strings, Stacks, Arrays, Edge cases                                          | O(n)       | O(n)  | Studied     |
| 2026-12-05 | TypeScript | [#121 Best Time to Buy and Sell Stock](https://leetcode.com/problems/best-time-to-buy-and-sell-stock/) | Easy       | Arrays, Running minimum, Single-pass optimisation                            | O(n)       | O(1)  | Hints       |
| 2026-12-07 | Python     | [#125 Valid Palindrome](https://leetcode.com/problems/valid-palindrome/)                               | Easy       | Strings, Two pointers, Character filtering                                   | O(n)       | O(n)  | Independent |
| 2026-12-13 | Go         | [#242 Valid Anagram](https://leetcode.com/problems/valid-anagram/)                                     | Easy       | Strings, Sorting                                                             | O(n log n) | O(n)  | Independent |
| 2026-12-14 | PHP        | Quest: Data Structures and Algorithms - Array I (3/3)                                                  | Easy       | Arrays, Iteration, Concatenation                                             | O(n)       | O(1)* | Independent |
| 2026-12-17 | SQL        | Quest: Database - SQL 1 (4/4)                                                                          | Easy       | LEFT JOIN, Self-joins, Filtering, NULL handling, Modulo, Sorting             | —          | —     | Independent |
| 2026-12-19 | PHP        | [#146 LRU Cache](https://leetcode.com/problems/lru-cache/)                                             | Medium     | Cache Design, Hash Maps, Eviction Policies, Regression Testing               | O(n)       | O(n)  | Independent |
| 2026-12-20 | PHP        | [#1980 Find Unique Binary String](https://leetcode.com/problems/find-unique-binary-string/)            | Medium     | Binary Conversion, String Formatting, Searching                              | O(n³)      | O(n)  | Independent |
| 2026-12-21 | Python | Quest: Maths - Arithmetic and Basic Reasoning (Q1) | Easy | Sorting, Arithmetic Progression, Iteration | O(n log n) | O(n) | Independent |

## Assistance Levels

| Level       | Description                                         |
|-------------|-----------------------------------------------------|
| Independent | Solved without assistance.                          |
| Hints       | Received directional hints without implementation.  |
| Guided      | Required significant assistance with the algorithm. |
| Studied     | Learned from an existing solution.                  |

## Run TypeScript tests

```shell
node --test easy/0121-Best-Time-to-Buy-and-Sell-Stock-test.ts
```

## Run Python3 tests

```shell
clear; python3 easy/p0125_valid_palindrome_test.py -v

clear; python3 easy/p0125_valid_palindrome_test.py -v -k test_example_3
```

## Run Go tests

```shell
go test ./easy -v
go test ./easy -v -run '^TestExample1$'
```
