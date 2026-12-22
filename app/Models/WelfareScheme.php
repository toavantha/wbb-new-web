<?php

namespace App\Models;

use App\Support\LocalizedText;
use Database\Factories\WelfareSchemeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class WelfareScheme extends Model
{
    /** @use HasFactory<WelfareSchemeFactory> */
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'content',
        'monthly_allowance',
        'sort_order',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (WelfareScheme $welfareScheme): void {
            if (filled($welfareScheme->slug)) {
                return;
            }

            $englishName = (string) ($welfareScheme->content['en']['name'] ?? '');
            $welfareScheme->slug = static::uniqueSlug($englishName);
        });
    }

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'monthly_allowance' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    public function publicUrl(): string
    {
        if ($this->parent_id !== null) {
            $parentSlug = $this->parent?->slug;

            if (is_string($parentSlug) && $parentSlug !== '') {
                return route('schemes.show', ['welfareScheme' => $parentSlug]).'#'.$this->slug;
            }
        }

        return route('schemes.show', ['welfareScheme' => $this->slug]);
    }

    /**
     * @return array{name: string, badge: string, duration: string, description: string, indicators: array<int, string>}
     */
    public function localizedContent(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $locale = in_array($locale, ['en', 'si', 'ta'], true) ? $locale : 'en';
        $content = is_array($this->content) ? $this->content : [];
        $english = is_array($content['en'] ?? null) ? $content['en'] : [];
        $selected = $locale === 'en' || ! is_array($content[$locale] ?? null) ? $english : $content[$locale];
        $indicators = $selected['indicators'] ?? [];
        $indicators = is_array($indicators) ? array_values(array_filter($indicators, fn (mixed $indicator): bool => is_string($indicator) && trim($indicator) !== '')) : [];

        if ($indicators === []) {
            $englishIndicators = $english['indicators'] ?? [];
            $indicators = is_array($englishIndicators) ? array_values(array_filter($englishIndicators, fn (mixed $indicator): bool => is_string($indicator) && trim($indicator) !== '')) : [];
        }

        return [
            'name' => LocalizedText::value($selected['name'] ?? null, $english['name'] ?? ''),
            'badge' => LocalizedText::value($selected['badge'] ?? null, $english['badge'] ?? ''),
            'duration' => LocalizedText::value($selected['duration'] ?? null, $english['duration'] ?? ''),
            'description' => LocalizedText::value($selected['description'] ?? null, $english['description'] ?? ''),
            'indicators' => $indicators,
        ];
    }

    /**
     * @return array{name: string, badge: string, duration: string, description: string, indicators: array<int, string>, slug: string, url: string, allowance: string, monthly_allowance: int}
     */
    public function publicCard(): array
    {
        return [
            ...$this->localizedContent(),
            'slug' => (string) $this->slug,
            'url' => $this->publicUrl(),
            'monthly_allowance' => $this->monthly_allowance,
            'allowance' => 'Rs. '.number_format($this->monthly_allowance).' / month',
        ];
    }

    private static function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'scheme';
        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
