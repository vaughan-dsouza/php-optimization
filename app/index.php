<?php

ini_set('max_execution_time', 600);

echo "🐘 PHP Optimization Dojo 🚀<br>";

// Benchmark 1: simple loop
$start = microtime(true);

$sum = 0;
for ($i = 0; $i < 10_000_000; $i++) {
    $sum += $i;
}

$time = microtime(true) - $start;
echo "Loop sum = $sum (took {$time} seconds)<br>";

// Benchmark 2: Fibonacci (CPU heavy, JIT shines here)
//function fib($n): int {
//    if ($n < 2) return $n;
//    return fib($n - 1) + fib($n - 2);
//}

//$start = microtime(true);
//$fib40 = fib(20); // recursive CPU load
//$time = microtime(true) - $start;
//echo "fib(40) = $fib40 (took {$time} seconds)<br>";

// Naive recursive Fibonacci (what you had):
function fib_naive($n) {
    if ($n <= 1) return $n;
    return fib_naive($n - 1) + fib_naive($n - 2);
}

// Memoized Fibonacci
function fib_memo($n, &$memo = []) {
    if ($n <= 1) return $n;

    if (isset($memo[$n])) {
        return $memo[$n]; // ✅ Return cached result
    }

    $memo[$n] = fib_memo($n - 1, $memo) + fib_memo($n - 2, $memo);
    return $memo[$n];
}

// Iterative Fibonacci (fastest)
function fib_iterative($n) {
    if ($n <= 1) return $n;

    $a = 0; $b = 1;
    for ($i = 2; $i <= $n; $i++) {
        $tmp = $a + $b;
        $a = $b;
        $b = $tmp;
    }
    return $b;
}

// --- Testing in your output ---
$start = microtime(true);
echo "fib_naive(27) = " . fib_naive(27) . " (took " . (microtime(true) - $start) . " seconds)<br>\n";

$start = microtime(true);
echo "fib_memo(27) = " . fib_memo(27) . " (took " . (microtime(true) - $start) . " seconds)<br>\n";

$start = microtime(true);
echo "fib_iterative(27) = " . fib_iterative(27) . " (took " . (microtime(true) - $start) . " seconds)<br>\n";

// Benchmark 3: Redis cache test
try {
    $redis = new Redis();
    $redis->connect('redis', 6379);
    $redis->set('hello', 'world');
    $val = $redis->get('hello');
    echo "Redis says: $val<br>";
} catch (Exception $e) {
    echo "Redis not working: " . $e->getMessage();
}

echo "<br>✅ Done.";
