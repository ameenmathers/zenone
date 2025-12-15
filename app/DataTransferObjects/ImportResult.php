<?php

namespace App\DataTransferObjects;

readonly class ImportResult
{
    public function __construct(
        public bool $success,
        public int $imported,
        public int $failed,
        public array $errors = [],
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'imported' => $this->imported,
            'failed' => $this->failed,
            'errors' => $this->errors,
        ];
    }
}
