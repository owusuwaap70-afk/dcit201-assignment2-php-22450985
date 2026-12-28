<?php
declare(strict_types=1);

// Name: Nsiah Priscilla Owusuwaa | Student ID: 22450985 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\n" . $count . " records\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->title . "\n" . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        return rtrim($output) . $this->formatFooter(count($rows));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        );

        return implode(",", $values);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . "\n\n";
        $heading .= "| " . implode(" | ", $columns) . " |\n";
        $heading .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return $heading;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => str_replace("|", "\\|", (string) $value),
            array_values($row)
        )) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . "/output";

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . "/" . $basename . "." . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}