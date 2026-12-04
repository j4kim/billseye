<?php

namespace App\Tools;

use Illuminate\Http\UploadedFile;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BaseImporter
{
    public Carbon $now;
    public UploadedFile $file;
    public string $filename;
    public string $storedPath;
    public string $absolutePath;

    // to be overriden
    protected string $type = "base";
    public array $rows = [];
    public function getContent() {}
    public function startDate() {}
    public function endDate() {}

    public function __construct(UploadedFile $file)
    {
        $this->now = now();
        $this->file = $file;
        $this->filename = "traffic/" . implode("_", [
            $this->now->format("YmdHis"),
            $this->type,
            $file->getClientOriginalName(),
        ]);
        $this->storedPath = $file->storeAs($this->filename);
        $this->absolutePath = Storage::path($this->storedPath);
    }

    public function import(bool $ignoreDuplicates = false)
    {
        $exportId = DB::table("traffic_exports")->insertGetId([
            "start_date" => $this->startDate(),
            "end_date" => $this->endDate(),
            "type" => $this->type,
            "content" => $this->getContent(),
            "created_at" => $this->now,
            "updated_at" => $this->now,
        ]);

        $rows = array_map(
            fn($row) => array_merge(
                $row,
                [
                    "created_at" => $this->now,
                    "updated_at" => $this->now,
                    "traffic_export_id" => $exportId
                ]
            ),
            $this->rows
        );

        if ($ignoreDuplicates) {
            foreach ($rows as $row) {
                $exists = DB::table("traffic_movements")->where([
                    'date' => $row['date'],
                    'text' => $row['text'],
                    'credit' => $row['credit'],
                    'debit' => $row['debit'],
                    'deleted_at' => null,
                ])->exists();
                if (!$exists) {
                    DB::table("traffic_movements")->insert($row);
                }
            }
        } else {
            DB::table("traffic_movements")->insert($rows);
        }
    }
}
