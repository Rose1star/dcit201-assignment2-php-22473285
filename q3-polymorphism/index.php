<?php
// Q3. Adzika Rose Afi, 22473285
declare(strict_types=1);
require_once __DIR__. '/MobileMoney.php';
require_once __DIR__. '/CardPayment.php';
require_once __DIR__. '/CashPayment.php';
require_once __DIR__. '/BankTransfer.php';
require_once __DIR__. '/checkout.php';

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0554279474'),
    new CardPayment('12350996854993856'),
    new CashPayment(),
    new BankTransfer('absa Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method){
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("Total Fees GHS %.2f", $totalFees). "\n". "\n";

try {
    $invalidMomo = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Caught expected error: " . $e->getMessage() . PHP_EOL;
}
