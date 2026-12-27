<?php
declare(strict_types=1);

// Emmanuel Yeboah Agyei, 22487735, Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract public function formatHeader(array $columns): string;
    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "{$count} record(s) | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    public function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn ($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n{$header}\n{$separator}";
    }

    public function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            fn ($value): string => str_replace(['|', "\n"], ['\\|', ' '], (string) $value),
            array_values($row)
        )) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }
    $path = $outputDirectory . DIRECTORY_SEPARATOR . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ['Student ID' => '22487735', 'Name' => 'Ama Mensah', 'Score' => 82],
    ['Student ID' => '22487736', 'Name' => 'Kojo Asare', 'Score' => 74],
    ['Student ID' => '22487737', 'Name' => 'Maya Ofori', 'Score' => 91],
];

$csv = new CsvExporter('Lab Scores', '2026-12-27');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-27');

echo "CSV:\n" . $csv->export($rows) . "\n\n";
echo "Markdown:\n" . $markdown->export($rows) . "\n";

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $exception) {
    echo 'ReportExporter cannot be instantiated: ' . $exception->getMessage() . "\n";
}
