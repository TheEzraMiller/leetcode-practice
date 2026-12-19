<?php

require_once __DIR__.'/Q1_LRU_Cache.php';

$passed = 0;
$failed = 0;

function expectSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            "$message | Expected: ".var_export($expected, true).
            " | Actual: ".var_export($actual, true)
        );
    }
}

function runTest(string $name, callable $test): void
{
    global $passed, $failed;

    try {
        $test();
        echo "\033[32mPASS\033[0m $name\n";
        $passed++;
    } catch (Throwable $e) {
        echo "\033[31mFAIL\033[0m $name\n";
        echo "     ".$e->getMessage()."\n";
        $failed++;
    }
}

// Example 1 from LeetCode
runTest('Example 1', function () {
    $cache = new LRUCache(2);

    $cache->put(1, 1);
    $cache->put(2, 2);
    expectSame(1, $cache->get(1), 'Get key 1');

    $cache->put(3, 3);
    expectSame(-1, $cache->get(2), 'Get evicted key 2');

    $cache->put(4, 4);
    expectSame(-1, $cache->get(1), 'Get evicted key 1');
    expectSame(3, $cache->get(3), 'Get key 3');
    expectSame(4, $cache->get(4), 'Get key 4');
});

runTest('Submit 1', function () {
    // ["LRUCache","get","put","get","put","put","get","get"]
    // [[2],[2],[2,6],[1],[1,5],[1,2],[1],[2]]

    // expected: [null,-1,null,-1,null,null,2,6]
    $cache = new LRUCache(2);

    expectSame(-1, $cache->get(2), 'missing 2');

    $cache->put(2, 6);
    expectSame(-1, $cache->get(1), 'missing 1');

    $cache->put(1, 5);
    $cache->put(1, 2);
    expectSame(2, $cache->get(1), 'Get 2');

    expectSame(6, $cache->get(2), 'Get 6');
});
runTest('Submit 2', function () {
    // ["LRUCache","put","put","put","put","get","get"]
    // [[2],       [2,1],[1,1],[2,3],[4,1],[1],[2]]

    // [null,null,null,null,null,-1,3]
    $cache = new LRUCache(2);

    $cache->put(2, 1);
//    echo "\n===================\n";
    $cache->put(1, 1);
//    echo "\n===================\n";
    $cache->put(2, 3);
//    echo "\n===================\n";
    $cache->put(4, 1);
//    echo "\n===================\n";
    expectSame(-1, $cache->get(1), 'missing 1');
//    echo "\n===================\n";
    expectSame(3, $cache->get(2), 'get 2');
});

// Additional scenarios
runTest('Missing key returns -1', function () {
    $cache = new LRUCache(2);

    expectSame(-1, $cache->get(99), 'Missing key');
});

runTest('Capacity of 1', function () {
    $cache = new LRUCache(1);

    $cache->put(1, 100);
    expectSame(100, $cache->get(1), 'First value');

    $cache->put(2, 200);
    expectSame(-1, $cache->get(1), 'Previous key');
    expectSame(200, $cache->get(2), 'New key');
});

runTest('Updating an existing key', function () {
    $cache = new LRUCache(2);

    $cache->put(1, 10);
    $cache->put(2, 20);
    $cache->put(1, 99);

    expectSame(99, $cache->get(1), 'Updated value');
    expectSame(20, $cache->get(2), 'Other value');
});

runTest('Accessing a key affects subsequent eviction', function () {
    $cache = new LRUCache(2);

    $cache->put(1, 10);
    $cache->put(2, 20);
    expectSame(10, $cache->get(1), 'Access key 1');

    $cache->put(3, 30);

    expectSame(-1, $cache->get(2), 'Evicted key');
    expectSame(10, $cache->get(1), 'Retained key 1');
    expectSame(30, $cache->get(3), 'New key 3');
});

echo "\n";
echo "Passed: $passed | Failed: $failed\n";

exit($failed > 0 ? 1 : 0);
