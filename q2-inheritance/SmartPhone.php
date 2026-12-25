<?php
// NAME: NAADAAR SAMUEL MAAMENIENO 
// ID: 22439321
// QUESTION 2

class SmartPhone extends ElectronicItem {

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }


    public function getSummary(): string {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}

?>