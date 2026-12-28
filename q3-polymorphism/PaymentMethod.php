<?php
//Q3. Adzika Rose Afi, 22473285
declare(strict_types =1);
interface PaymentMethod{
    public function getName(): string;
    public function getFee  (float $amount): string;

}