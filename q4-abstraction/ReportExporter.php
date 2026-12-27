<?php
//Q4. Adzika Rose Afi, 22473285
declare(strict_types=1);
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable{
    use Timestampable;
    public function __construct(protected string $title, protected string $date){

    }
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;


public function formatFooter(int $count): string
{
    return "\n". $count ." records." . PHP_EOL . $this->stamp($this->date);
}
final public function export(array $rows): string {
if (empty($rows)){
    return $this->formatFooter(0);
}
$coloumns =array_keys($rows[0]);
$output = $this->formatHeader($coloumns) . PHP_EOL ;

foreach ($rows as $row){
    $output .= $this->formatRow($row).PHP_EOL ;
}
$output .= $this->formatFooter(count($rows));
return  $output;
}



}



