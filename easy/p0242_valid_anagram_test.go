package easy

import "testing"

func TestExample1(t *testing.T) {
    result := isAnagram("anagram", "nagaram")

    if result != true {
        t.Errorf("Expected true, got %v", result)
    }
}

func TestExample2(t *testing.T) {
    result := isAnagram("rat", "car")

    if result != false {
        t.Errorf("Expected false, got %v", result)
    }
}