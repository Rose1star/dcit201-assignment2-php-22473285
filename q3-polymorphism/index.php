<?php
$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0554279474'),
    new CardPayment('12350996854993856'),
    new CashPayment(),
    new BankTransfer('absa Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method){
    echo checkout($methods, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("Total Fees GHS %.2f", $totalFees). "\n". "\n";
