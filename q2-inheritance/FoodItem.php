<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 2

declare(strict_types = 1);

class FoodItem extends Product {

    public function __construct(string $name, float $price, string $sku, private string $expiryDate) {
        parent::__construct($name, $price, $sku);
    } 

    public function isExpired(string $today): bool {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}

?>
