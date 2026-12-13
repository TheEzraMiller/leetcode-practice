package easy

// import "fmt"
import "slices"
import "strings"

/*
#242 - Valid Anagram
Difficulty: Easy
https://leetcode.com/problems/valid-anagram/
*/
func isAnagram(s string, t string) bool {
//     fmt.Println("s:" + s + "\nt:" + t)
//     fmt.Println(s[0])

    arr:=strings.Split(s, "")
    slices.Sort(arr)
//     fmt.Println(arr)
    s=strings.Join(arr, "")

    arr2:=strings.Split(t, "")
    slices.Sort(arr2)
//     fmt.Println(arr2)
    t=strings.Join(arr2, "")

    return s==t
}
