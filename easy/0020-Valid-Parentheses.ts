/**
 * https://leetcode.com/problems/valid-parentheses/description/
 * '(', ')', '{', '}', '[' and ']'
 *
 * @param s
 */
export default function isValid(s: string): boolean {
    const openingBrackets: string[] = ['(', '{', '[']
    const closingBrackets: string[] = [')', '}', ']']
    const seenBrackets: string[] = []

    for (let i = 0; i < s.length; i++) {
        if (openingBrackets.indexOf(s[i]) > -1) { // if this is an opening bracket
            seenBrackets.push(s[i]) // Add to stack
            continue
        }
        if (closingBrackets.indexOf(s[i]) > -1) { // if this is an closing bracket
            const lastBracket = seenBrackets.pop()
            if (lastBracket === '(' && s[i] === ')') {
                continue // good match
            }
            if (lastBracket === '[' && s[i] === ']') {
                continue // good match
            }
            if (lastBracket === '{' && s[i] === '}') {
                continue // good match
            }
            return false // unexpected bracket
        }
    }
    if (seenBrackets.length > 0) {
        return false // open brackets left
    }
    return true
}
