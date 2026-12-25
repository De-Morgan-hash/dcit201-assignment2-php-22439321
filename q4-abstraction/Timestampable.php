<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 4

declare(strict_types = 1);

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on {$date}";
    }
}

?>