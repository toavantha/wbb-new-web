<?php

namespace App\Models;

use Database\Factories\RtiDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class RtiDocument extends Model
{
    /** @use HasFactory<RtiDocumentFactory> */
    use HasFactory;

    public const LOCALES = ['en', 'si', 'ta'];

    public const SECTIONS = [
        'act',
        'regulations',
        'application-form',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'section',
        'file_path',
        'file_path_si',
        'file_path_ta',
    ];

    public static function titleKey(string $section): string
    {
        return match ($section) {
            'act' => 'rti_act',
            'regulations' => 'rti_regulations',
            'application-form' => 'rti_application_form',
            default => throw new InvalidArgumentException('Unsupported RTI section.'),
        };
    }

    public static function summaryKey(string $section): string
    {
        return match ($section) {
            'act' => 'act_summary',
            'regulations' => 'regulations_summary',
            'application-form' => 'application_form_summary',
            default => throw new InvalidArgumentException('Unsupported RTI section.'),
        };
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
