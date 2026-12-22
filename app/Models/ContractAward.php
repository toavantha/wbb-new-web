<?php

namespace App\Models;

use App\Support\ManagedStorage;
use Database\Factories\ContractAwardFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractAward extends Model
{
    /** @use HasFactory<ContractAwardFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'title_si',
        'title_ta',
        'published_date',
        'file_path',
        'file_size',
        'is_active',
    ];

    protected $casts = [
        'published_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the title in the requested or active locale, falling back to English.
     */
    public function localizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if ($locale === 'si' && filled($this->title_si)) {
            return $this->title_si;
        }

        if ($locale === 'ta' && filled($this->title_ta)) {
            return $this->title_ta;
        }

        return $this->title;
    }

    /**
     * Limit results to awards published on the public site.
     *
     * @param  Builder<ContractAward>  $query
     * @return Builder<ContractAward>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function fileExists(): bool
    {
        return filled($this->file_path) && ManagedStorage::exists($this->file_path);
    }
}
