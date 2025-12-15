<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

trait ParsesCsv
{
    protected array $requiredColumns = [];
    protected array $columnMapping = [];

    public function parseCsvFile(UploadedFile $file): LazyCollection
    {
        return LazyCollection::make(function () use ($file) {
            $handle = fopen($file->getRealPath(), 'r');

            $headers = $this->normalizeHeaders(fgetcsv($handle));

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) !== count($headers)) {
                    continue;
                }

                yield $this->mapRowToAssociativeArray($headers, $row);
            }

            fclose($handle);
        });
    }

    public function parseCsvString(string $content): Collection
    {
        $lines = explode("\n", trim($content));
        $headers = $this->normalizeHeaders(str_getcsv(array_shift($lines)));

        return collect($lines)
            ->filter(fn ($line) => !empty(trim($line)))
            ->map(fn ($line) => str_getcsv($line))
            ->filter(fn ($row) => count($row) === count($headers))
            ->map(fn ($row) => $this->mapRowToAssociativeArray($headers, $row));
    }

    protected function normalizeHeaders(array $headers): array
    {
        return array_map(function ($header) {
            $normalized = strtolower(trim($header));
            $normalized = preg_replace('/[^a-z0-9]+/', '_', $normalized);

            return $this->columnMapping[$normalized] ?? $normalized;
        }, $headers);
    }

    protected function mapRowToAssociativeArray(array $headers, array $row): array
    {
        return array_combine($headers, array_map('trim', $row));
    }

    public function validateHeaders(array $headers): array
    {
        $missing = array_diff($this->requiredColumns, $headers);

        return [
            'valid' => empty($missing),
            'missing' => $missing,
        ];
    }

    public function setRequiredColumns(array $columns): self
    {
        $this->requiredColumns = $columns;

        return $this;
    }

    public function setColumnMapping(array $mapping): self
    {
        $this->columnMapping = $mapping;

        return $this;
    }
}
