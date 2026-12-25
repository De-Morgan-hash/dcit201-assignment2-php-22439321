<?php
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 3

declare(strict_types = 1);

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}

?>