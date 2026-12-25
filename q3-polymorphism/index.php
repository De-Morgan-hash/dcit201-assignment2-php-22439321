<?php 
// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 3

declare(strict_types = 1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

echo "--- 1. PROCESSING CHECKOUTS FOR GHS 200.00 ---\n";

$methods = [
    new MobileMoney(Network::MTN, "0244123456"), 
    new CardPayment("4532015112830366"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n\n";

echo "--- 2. TESTING INVALID MOBILE MONEY NUMBER ---\n";
try {
    $badMomo = new MobileMoney(Network::Telecel, "201234567");
} catch (InvalidArgumentException $e) {
    echo "Rejected invalid number: " . $e->getMessage() . "\n";
}

?>
