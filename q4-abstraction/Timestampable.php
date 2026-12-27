<?php

declare(strict_types =1);
trait Timestampable
{
    public function stamp(array $date): string
    {
        return "Generated on joined to" . $date;
    }
}