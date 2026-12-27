<?php
//Q4. Adzika Rose Afi, 22473285
declare(strict_types =1);
require_once __DIR__ . '/Exportable.php';
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)){
    mkdir($dir, 0777, true);
    }
    $path = $dir. '/' . $basename . '.' .$e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}