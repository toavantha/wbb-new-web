<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class LegalPage extends Model
{
    public const SLUGS = [
        'privacy-policy',
        'copyright-notice',
        'disclaimer',
    ];

    protected $fillable = [
        'slug',
        'title',
        'title_si',
        'title_ta',
        'body',
        'body_si',
        'body_ta',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function localized(string $attribute, ?string $locale = null): string
    {
        if (! in_array($attribute, ['title', 'body'], true)) {
            throw new InvalidArgumentException('Unsupported localized legal page attribute.');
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

    public function routeName(): string
    {
        return match ($this->slug) {
            'privacy-policy' => 'legal.privacy',
            'copyright-notice' => 'legal.copyright',
            'disclaimer' => 'legal.disclaimer',
            default => throw new InvalidArgumentException('Unknown legal page.'),
        };
    }
}
