package main

import "fmt"


// https://leetcode.com/problems/find-center-of-star-graph/submissions/2229096546/?envType=daily-question&envId=2026-12-31
func findCenter(edges [][]int) int {
	if edges[0][0] == edges[1][0] || edges[0][0] == edges[1][1] {
		return edges[0][0]
	}
	return edges[0][1]
}

func main() {
	edges := [][]int{{1, 2}, {2, 3}, {4, 2}}
	fmt.Println("Result: ", findCenter(edges))

	edges = [][]int{{1, 2}, {5, 1}, {1, 3}, {1, 4}}
	fmt.Println("Result: ", findCenter(edges))
}
