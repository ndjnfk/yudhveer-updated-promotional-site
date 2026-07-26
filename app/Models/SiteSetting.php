<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = [
        'logo',
    ];

    /**
     * The site only ever has one branding row. Returns it, or an unsaved model
     * so the front end still renders its default logo before an admin has
     * saved the settings page for the first time.
     */
    public static function current(): self
    {
        return static::query()->orderBy('id')->first() ?? new static;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return filled($this->logo)
            ? Storage::disk('public')->url($this->logo)
            : null;
    }
}
