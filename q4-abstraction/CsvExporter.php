<?php
//  Q4. Adzika Rose Afi, 22473285
require_once 'ReportExporter.php';
class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
       return 'csv';
    }

    protected function formatHeader(array $columns): string{
        return implode(',', $columns);
    }
    protected function formatRow(array $row): string{
        return implode(',', $row);
    }

}