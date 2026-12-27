<?php
// Adzika Rose Afi, 22473285, Q4
declare(strict_types =1);
interface Exportable{
    public function export(array $rows): string;
    public  function getFileExtension() : string;
}



