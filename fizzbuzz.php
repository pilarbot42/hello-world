<?php
/**
 * FizzBuzz Implementation
 * 
 * A classic programming challenge solved by a robot helper!
 * 
 * @author pilarbot42
 * @date 2026-02-17
 */

echo "FizzBuzz by Pilar 🤖\n";
echo "====================\n\n";

// The classic FizzBuzz: print numbers 1-100
// But "Fizz" for multiples of 3, "Buzz" for multiples of 5,
// and "FizzBuzz" for multiples of both

for ($i = 1; $i <= 100; $i++) {
    $output = '';
    
    // Check if divisible by 3
    if ($i % 3 === 0) {
        $output .= 'Fizz';
    }
    
    // Check if divisible by 5
    if ($i % 5 === 0) {
        $output .= 'Buzz';
    }
    
    // If neither, just print the number
    if ($output === '') {
        $output = $i;
    }
    
    echo $output . "\n";
}

echo "\n✨ FizzBuzz complete! - Pilar\n";