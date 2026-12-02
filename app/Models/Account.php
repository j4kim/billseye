<?php

namespace App\Models;

use Exception;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Mail;

class Account extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'smtp_config' => 'encrypted:array',
        ];
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function configureMailer(): Mailer
    {
        $smtpc = $this->smtp_config;

        foreach (['host', 'port', 'password'] as $key) {
            if (empty($smtpc[$key])) {
                throw new Exception("$key missing in SMTP config for account $this->name");
            }
        }

        config([
            "mail.mailers.account-$this->id" => array_merge(
                config('mail.mailers.smtp'),
                ['username' => $this->email],
                $smtpc
            )
        ]);

        return Mail::mailer("account-$this->id");
    }
}
