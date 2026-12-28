<?php
// Q.2 Adzika Rose Afi
class ElectronicItem extends Product
{  public function  __construct(
    string $name,
    float $price,
    string $sku,
    protected int $warrantyMonths)
{
    parent :: __construct($name, $price, $sku);
        $this->$warrantyMonths = $this->warrantyMonths;
}

public function getSummary(): string{
    return parent:: getSummary(). " | Warranty: ". $this->warrantyMonths ." months";
}


}