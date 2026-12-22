<?php

namespace App\Models;

use Database\Factories\InformationOfficerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class InformationOfficer extends Model
{
    /** @use HasFactory<InformationOfficerFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'name_si',
        'name_ta',
        'telephone',
        'mobile',
        'email',
        'photo_path',
    ];

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if (in_array($locale, ['si', 'ta'], true)) {
            $translation = $this->getAttribute('name_'.$locale);

            if (is_string($translation) && trim($translation) !== '') {
                return $translation;
            }
        }

        return is_string($this->name) ? $this->name : '';
    }

    public function photoUrl(): ?string
    {
        if (! is_string($this->photo_path) || $this->photo_path === '') {
            return null;
        }

        return Storage::disk('public')->url($this->photo_path);
    }
}
