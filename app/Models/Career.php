<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;

    public const DOCUMENT_TYPES = ['tor', 'details', 'application'];

    public const DOCUMENT_LOCALES = ['en', 'si', 'ta'];

    protected $fillable = [
        'title',
        'department',
        'employment_type',
        'location',
        'salary_scale',
        'description',
        'qualifications',
        'closing_date',
        'original_closing_date',
        'attachment_url',
        'tor_file_path',
        'details_file_path',
        'application_file_path',
        'tor_si_file_path',
        'details_si_file_path',
        'application_si_file_path',
        'tor_ta_file_path',
        'details_ta_file_path',
        'application_ta_file_path',
        'is_active',
    ];

    protected $casts = [
        'closing_date' => 'date',
        'original_closing_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * @param  Builder<Career>  $query
     * @return Builder<Career>
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('closing_date', '>=', Carbon::today());
    }

    /**
     * @param  Builder<Career>  $query
     * @return Builder<Career>
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('closing_date', '<', Carbon::today());
    }

    public function isExpired(): bool
    {
        if ($this->closing_date === null) {
            return false;
        }

        return $this->closing_date->lt(Carbon::today());
    }

    public function isExtended(): bool
    {
        return $this->original_closing_date !== null
            && $this->closing_date !== null
            && $this->closing_date->gt($this->original_closing_date);
    }
}
