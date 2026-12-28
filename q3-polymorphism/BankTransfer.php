<?php
//  Q3. Adzika Rose Afi, 22473285
declare(strict_types=1);
require_once __DIR__. '/PaymentMethod.php';
class BankTransfer implements PaymentMethod{
    readonly
    public function __construct(string $bankName){
        $this->bankName = $bankName;
    }
    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }
    public function getFee(float $amount): float
    {
        return 3.50;
    }


}