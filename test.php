<?php

echo "Running PHP test...\n";

$a = 10;
$b = 20;
$result = $a + $b;

if ($result === 30) {
    echo "TEST PASSED\n";
    exit(0);
} else {
    echo "TEST FAILED\n";
    exit(1);
}
