import {test} from 'node:test'
import assert from 'node:assert/strict'
import isValid from './0020-Valid-Parentheses.ts'

test('Example 1', () => {
    const input = '()'
    const expected = true

    const actual = isValid(input)

    assert.strictEqual(actual, expected)
})

test('Example 2', () => {
    const input = '()[]{}'
    const expected = true

    const actual = isValid(input)

    assert.strictEqual(actual, expected)
})

test('Example 3', () => {
    const input = '(]'
    const expected = false

    const actual = isValid(input)

    assert.strictEqual(actual, expected)
})

test('Example 4', () => {
    const input = '['
    const expected = false

    const actual = isValid(input)

    assert.strictEqual(actual, expected)
})
