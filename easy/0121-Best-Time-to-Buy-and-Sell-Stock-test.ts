import {test} from 'node:test'
import assert from 'node:assert/strict'
import maxProfit from './0121-Best-Time-to-Buy-and-Sell-Stock.ts'

// test('Example 1', () => {
//     assert.strictEqual(maxProfit([7, 1, 5, 3, 6, 4]), 5)
// })
//
// test('Example 2', () => {
//     assert.strictEqual(maxProfit([7, 6, 4, 3, 1]), 0)
// })

test('Example 3', () => {
    assert.strictEqual(maxProfit([2, 1, 2, 1, 0, 1, 2]), 2)
})
