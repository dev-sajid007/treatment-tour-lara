<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class Setting extends Model
{
    use HasFactory;
    protected $fillable = [
        'website_name',
        'business_email',
        'business_phone',
        'logo',
        'favicon',
        'attend_delay',
        'currency',
        'cut_persent',
        'address',
        'company_foundation_year',
        'email_verification_enabled',
    ];

    protected $casts = [
        'email_verification_enabled' => 'boolean',
    ];

    /**
     * Whether users must verify their email before reaching their dashboard.
     * Off when no settings row or column exists yet (fresh or not yet migrated database).
     */
    public static function emailVerificationEnabled(): bool
    {
        try {
            return (bool) static::query()->value('email_verification_enabled');
        } catch (Throwable) {
            return false;
        }
    }
}
