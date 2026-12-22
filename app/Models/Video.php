<?php

namespace App\Models;

use App\Support\LocalizedText;
use App\Support\VideoLink;
use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'title_si',
        'title_ta',
        'description',
        'description_si',
        'description_ta',
        'video_url',
        'uploaded_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'uploaded_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function localized(string $attribute, ?string $locale = null): string
    {
        if (! in_array($attribute, ['title', 'description'], true)) {
            throw new InvalidArgumentException('Unsupported localized video attribute.');
        }

        $locale ??= app()->getLocale();
        $english = $this->getAttribute($attribute);

        if (! in_array($locale, ['si', 'ta'], true)) {
            return is_string($english) ? $english : '';
        }

        return LocalizedText::value($this->getAttribute($attribute.'_'.$locale), $english);
    }

    /**
     * @return array{provider: string, source: string}|null
     */
    public function playback(): ?array
    {
        return is_string($this->video_url) ? VideoLink::parse($this->video_url) : null;
    }
}
