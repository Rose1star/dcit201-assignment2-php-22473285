<?php
declare(strict_types=1);
require_once __DIR__. '/PaymentMethod.php';
require_once __DIR__. '/Network.php';
class MobileMoney implements PaymentMethod{
    public function __construct(private Network $network, private string $phone){
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new ExceptionInvalidArgumentException("Phone number must be 10 digits.");
        }

    }
        public function getName(): string{
            return "Network(" . $this->network->name . ")";
        }
    public function getFee  (float $amount): float{
            return  $amount * 0.01;
        }

}



