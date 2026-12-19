<?php

/**
 * https://leetcode.com/problems/lru-cache/
 */
class LRUCache
{
    private int $capacity;
    private array $cache = [];
    private array $stack = [];

    /**
     * @param  Integer  $capacity
     */
    function __construct($capacity)
    {
        $this->capacity = $capacity;
    }

    /**
     * @param  Integer  $key
     *
     * @return Integer
     */
    function get($key): int
    {
        if (! isset($this->cache[$key])) {
//            print_r(['get' => [$key, -1], 'cache' => $this->cache, 'stack' => $this->stack,]);

            return -1; // missing
        }

        // Update stack's order
        $stackKey = array_search($key, $this->stack);
        unset($this->stack[$stackKey]);
        $this->stack[] = $key;

//        print_r(['get' => [$key, $this->cache[$key]], 'cache' => $this->cache, 'stack' => $this->stack,]);

        return $this->cache[$key];
    }

    /**
     * @param  Integer  $key
     * @param  Integer  $value
     *
     * @return NULL
     */
    function put($key, $value): null
    {
        if (count($this->cache) >= $this->capacity // At capacity
            && ! isset($this->cache[$key]) // new value is not going to override one of existing ones
        ) {
            // throw out oldest
            $oldestKey = array_shift($this->stack);
            unset($this->cache[$oldestKey]);
        }
        // Add new one & record it's order
        $this->cache[$key] = $value;

//        print_r(['starting stack' => $this->stack,]);
        // Update stack's order
        $stackKey = array_search($key, $this->stack);
        if ($stackKey !== false) {
            unset($this->stack[$stackKey]);
        }
//        print_r(['unset stack' => $this->stack,]);
        $this->stack[] = $key;

//        print_r(['put' => [$key, $value], 'cache' => $this->cache, 'stack' => $this->stack,]);
        if (count($this->stack) > $this->capacity) {
            throw new Exception('Over capacity');
        }

        return null;
    }
}
