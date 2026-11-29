import {test} from 'node:test'
import assert from 'node:assert/strict'
import containsDuplicate from './0217-Contains-Duplicate.ts'

test('Example 1', () => {
    const input = [1, 2, 3, 1]
    const expected = true

    const actual = containsDuplicate(input)

    assert.strictEqual(actual, expected)
})

test('Example 2', () => {
    const input = [1, 2, 3, 4]
    const expected = false

    const actual = containsDuplicate(input)

    assert.strictEqual(actual, expected)
})

test('Example 3', () => {
    const input = [1, 1, 1, 3, 3, 4, 3, 2, 4, 2]
    const expected = true

    const actual = containsDuplicate(input)

    assert.strictEqual(actual, expected)
})
