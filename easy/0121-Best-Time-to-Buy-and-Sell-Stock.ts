/**
 * https://leetcode.com/problems/best-time-to-buy-and-sell-stock/description
 *
 * Accepted
 * 213 / 213 testcases passed
 * Runtime: 9ms Beats: 11.79%
 * Memory: 69.81MB Beats: 36.28%
 *
 * @param prices
 */
export default function maxProfit(prices: number[]): number {
    let previousMinValue: number | undefined
    let maxProfit = 0
    prices.forEach(price => {
        if (typeof previousMinValue === 'undefined') {
            // First element - not yet selling point
            previousMinValue = price
            return
        } else {
            maxProfit = Math.max(maxProfit, price - previousMinValue)
        }
        previousMinValue = Math.min(price, previousMinValue)
    })
    return maxProfit
}
