<?php

namespace App\Models;

use App\Support\LocalizedText;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    public const VISION = 'vision';

    public const HISTORY = 'history';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'content',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    /**
     * @return array<string, array{label: string, long: bool}>
     */
    public static function fields(string $slug): array
    {
        if ($slug === self::HISTORY) {
            return [
                'authority' => ['label' => 'Page label', 'long' => false],
                'summary' => ['label' => 'Introduction', 'long' => true],
                'history' => ['label' => 'History', 'long' => true],
                'mandate' => ['label' => 'Mandate', 'long' => true],
            ];
        }

        return [
            'profile' => ['label' => 'Page label', 'long' => false],
            'summary' => ['label' => 'Introduction', 'long' => true],
            'vision_label' => ['label' => 'Vision label', 'long' => false],
            'vision_title' => ['label' => 'Vision heading', 'long' => false],
            'vision_text' => ['label' => 'Vision text', 'long' => true],
            'mission_label' => ['label' => 'Mission label', 'long' => false],
            'mission_title' => ['label' => 'Mission heading', 'long' => false],
            'mission_text' => ['label' => 'Mission text', 'long' => true],
            'objectives_label' => ['label' => 'Objectives label', 'long' => false],
            'objectives_intro' => ['label' => 'Objectives introduction', 'long' => true],
            'registry_title' => ['label' => 'First objective heading', 'long' => false],
            'registry_text' => ['label' => 'First objective text', 'long' => true],
            'criteria_title' => ['label' => 'Second objective heading', 'long' => false],
            'criteria_text' => ['label' => 'Second objective text', 'long' => true],
            'appeals_title' => ['label' => 'Third objective heading', 'long' => false],
            'appeals_text' => ['label' => 'Third objective text', 'long' => true],
        ];
    }

    public static function heading(string $slug): string
    {
        return $slug === self::HISTORY ? 'History' : 'Vision, Mission and Objectives';
    }

    public function text(string $field, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $content = $this->content ?? [];
        $english = $content['en'][$field] ?? '';
        $english = is_string($english) ? $english : '';

        if (! in_array($locale, ['si', 'ta'], true)) {
            return $english;
        }

        $translation = $content[$locale][$field] ?? null;

        return LocalizedText::value(is_string($translation) ? $translation : null, $english);
    }
}
