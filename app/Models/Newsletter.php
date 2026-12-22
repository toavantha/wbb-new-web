<?php

namespace App\Models;

use Database\Factories\NewsletterFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Newsletter extends Model
{
    /** @use HasFactory<NewsletterFactory> */
    use HasFactory;

    public const LOCALES = ['en', 'si', 'ta'];

    protected $fillable = [
        'published_date',
        'title',
        'title_si',
        'title_ta',
        'description',
        'description_si',
        'description_ta',
        'file_path',
        'file_path_si',
        'file_path_ta',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_date' => 'date',
        ];
    }

    public function localized(string $attribute, ?string $locale = null): string
    {
        if (! in_array($attribute, ['title', 'description'], true)) {
            throw new InvalidArgumentException('Unsupported localized newsletter attribute.');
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

    public function filePath(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        if (in_array($locale, ['si', 'ta'], true)) {
            $localizedPath = $this->getAttribute('file_path_'.$locale);

            if (is_string($localizedPath) && $localizedPath !== '') {
                return $localizedPath;
            }
        }

        return is_string($this->file_path) && $this->file_path !== ''
            ? $this->file_path
            : null;
    }

    public function hasOwnFile(string $locale): bool
    {
        $attribute = $locale === 'en' ? 'file_path' : 'file_path_'.$locale;
        $filePath = $this->getAttribute($attribute);

        return is_string($filePath) && $filePath !== '';
    }
}
