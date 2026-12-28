<?php
// Q3. Adzika Rose Afi, 22473285
declare(strict_types=1);
require_once __DIR__. '/PaymentMethod.php';

class CardPayment implements PaymentMethod{
    private readonly string $cardNumber;
public function __construct( string $cardNumber)
{
    $this->cardNumber = $cardNumber;
}
public function getName(): string
{
    return "Name ***". substr($this->cardNumber, -4);
 }
public function getFee(float $amount): float{
    return  $amount * 0.025;
}

}
