<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    public const LOCALES = ['en', 'si', 'ta'];

    protected $fillable = [
        'event_date',
        'name',
        'name_si',
        'name_ta',
        'venue',
        'venue_si',
        'venue_ta',
        'description',
        'description_si',
        'description_ta',
        'image_path',
        'image_path_si',
        'image_path_ta',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public function localized(string $attribute, ?string $locale = null): string
    {
        if (! in_array($attribute, ['name', 'venue', 'description'], true)) {
            throw new InvalidArgumentException('Unsupported localized event attribute.');
        }

        $locale ??= app()->getLocale();

        if (in_array($locale, ['si', 'ta'], true)) {
            $translation = $this->getAttribute($attribute.'_'.$locale);

            if (is_string($translation) && trim($translation) !== '') {
                return $translation;
            }
        }

        $englishContent = $this->getAttribute($attribute);

        return is_string($englishContent) ? $englishContent : '';
    }

    public function imageUrl(?string $locale = null): ?string
    {
        $imagePath = $this->imagePath($locale);

        if ($imagePath === null) {
            return null;
        }

        return Str::startsWith($imagePath, 'images/')
            ? asset($imagePath)
            : Storage::disk('public')->url($imagePath);
    }

    public function imagePath(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        if (in_array($locale, ['si', 'ta'], true)) {
            $localizedPath = $this->getAttribute('image_path_'.$locale);

            if (is_string($localizedPath) && $localizedPath !== '') {
                return $localizedPath;
            }
        }

        return is_string($this->image_path) && $this->image_path !== ''
            ? $this->image_path
            : null;
    }

    public function storedImageUrl(string $locale): ?string
    {
        $attribute = $locale === 'en' ? 'image_path' : 'image_path_'.$locale;
        $imagePath = $this->getAttribute($attribute);

        if (! is_string($imagePath) || $imagePath === '') {
            return null;
        }

        return Str::startsWith($imagePath, 'images/')
            ? asset($imagePath)
            : Storage::disk('public')->url($imagePath);
    }
}
