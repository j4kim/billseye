<?php

namespace App\Tools;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;
use RuntimeException;

class PostfinanceImporter extends BaseImporter implements ImporterInterface
{
    public array $dates = [];
    public array $rows = [];
    public Reader $reader;

    protected string $type = "postfinance";

    public function __construct(UploadedFile $file)
    {
        parent::__construct($file);
        $stream = Storage::readStream($this->storedPath);
        if (!is_resource($stream)) {
            throw new RuntimeException("Unable to read uploaded file: " . $this->storedPath);
        }

        $this->reader = Reader::fromStream($stream);
        $this->reader->setDelimiter(';');
        $this->read();
    }

    public function read()
    {
        $validHeader = [
            'Date', // 0
            'Texte de notification',
            'Crédit en CHF', // 2
            'Débit en CHF',
            'Label', // 4
            'Catégorie',
            'Valeur', // 6
            'Solde en CHF',
        ];
        $headerFound = false;
        foreach ($this->reader as $record) {
            if (count($record) === 2) {
                [$label, $value] = $record;
                if (str_starts_with($label, "Date")) {
                    $this->dates[] = Carbon::createFromFormat("=\\\"d.m.Y\"", $value)->toDateString();
                }
            } else if (count($record) > 2) {
                if ($record[0] === "Date") {
                    // header row
                    if ($record != $validHeader) {
                        abort(415, "Mauvais format de fichier, le header doit contenir: " . implode(';', $validHeader));
                    }
                    $headerFound = true;
                    continue;
                }
                if (!$headerFound) {
                    abort(415, "Ligne de données avant le header: " . implode(';', $record));
                }
                if (count($record) !== count($validHeader)) {
                    abort(415, "Une ligne de données n'a pas le bon nombre de colonnes: " . implode(';', $record));
                }
                $this->rows[] = [
                    "date" => Carbon::createFromFormat("d.m.Y", $record[0])->toDateString(),
                    "text" => $record[1],
                    "credit" => $record[2] ?: null,
                    "debit" => $record[3] ?: null,
                    "comment" => $record[5] ?: null,
                    "transaction_date" => Carbon::createFromFormat("d.m.Y", $record[6])->toDateString(),
                    "account_balance" => $record[7] ?: null,
                ];
            }
        }
    }

    public function getContent()
    {
        return Storage::get($this->storedPath);
    }

    public function startDate()
    {
        return @$this->dates[0];
    }

    public function endDate()
    {
        return @$this->dates[1];
    }
}
