<?php

namespace App\Tools;

use App\Models\BankExport;
use App\Models\Movement;

class BaseImporter
{
    public string $filePath;

    public BankExport $bankExport;

    // to be overriden
    protected string $type = "base";
    public array $rows = [];
    public function getContent() {}
    public function startDate() {}
    public function endDate() {}

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    public function import(bool $ignoreDuplicates = false)
    {
        $this->bankExport = BankExport::create([
            "start_date" => $this->startDate(),
            "end_date" => $this->endDate(),
            "type" => $this->type,
            "content" => $this->getContent(),
        ]);

        foreach ($this->rows as $row) {
            if ($ignoreDuplicates) {
                $exists = Movement::where([
                    'date' => $row['date'],
                    'text' => $row['text'],
                    'credit' => $row['credit'],
                    'debit' => $row['debit'],
                    'deleted_at' => null,
                ])->exists();
                if ($exists) {
                    continue;
                }
            }
            $this->bankExport->movements()->create($row);
        }
    }
}
