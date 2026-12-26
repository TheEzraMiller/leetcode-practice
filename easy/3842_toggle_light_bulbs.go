package main

import (
	"fmt"
	"slices"
)

// https://leetcode.com/problems/toggle-light-bulbs/?envType=daily-question&envId=2026-12-26
func toggleLightBulbs(bulbs []int) []int {
	results := make(map[int]int)
	for _, value := range bulbs {
		//		fmt.Println(index, value)

		if _, exists := results[value]; !exists {
			results[value] = 1
		} else {
			results[value] *= -1
		}
	}
	//	fmt.Println(results)

	int_results := []int{}
	for index, value := range results {
		if value > 0 {
			int_results = append(int_results, index)
		}
	}
	slices.Sort(int_results)

	return int_results
}

func main() {
	fmt.Println(toggleLightBulbs([]int{10, 30, 20, 10}))
}
