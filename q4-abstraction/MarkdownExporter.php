<?php
// Q4. Adzika Rose Afi
require_once 'ReportExporter.php';
class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }
    protected function formatHeader(array $columns): string{
        $header = '# '. $this->title . PHP_EOL . PHP_EOL;
        $header .= ' | ' . implode(' | ', $columns) . ' |' . PHP_EOL;
        $header .= '| ' . implode('| ', array_fill(0, count($columns), '---')) . ' |';
        return $header;
    }
    protected function formatRow(array $row): string{
        return '| '. implode(' |', $row). ' |';
    }


}