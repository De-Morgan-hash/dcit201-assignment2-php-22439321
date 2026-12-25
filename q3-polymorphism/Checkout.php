<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 3

declare(strict_types = 1);

function checkout(PaymentMethod $method, float $amount): string {
    $name = $method->getName();
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf("Method: %s | Amount: GHS %.2f | Fee: GHS  %.2f | Total: GHS %.2f",
    $name, $amount, $fee, $total);
}

?>