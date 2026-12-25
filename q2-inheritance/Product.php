<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 2

declare(strict_types = 1);

class Product {

    public function __construct(protected string $name, protected float $price, private string $sku) {

    }

    public final function getSku(): string {
        return $this->sku;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getSummary(): string {
        $formattedPrice = number_format($this->price, 2);
        return "{$this->name} ({$this->sku}) - GHS {$formattedPrice}";
    }

    public function applyDiscount(float $percent): void {
        $this->price = $this->price * (1 - ($percent / 100));
    }
}

?>