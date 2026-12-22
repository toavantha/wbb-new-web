<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    /**
     * Key Document categories stored in the database, mapped to translation keys.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'Welfare Benefits Act' => 'welfare_benefits_act',
        'Gazettes' => 'gazettes',
        'Circulars' => 'circulars',
        'Annual Reports' => 'annual_reports',
        'Training Materials' => 'training_materials',
    ];

    public const FORMS_TAB = 'forms-handbooks';

    /**
     * @var list<string>
     */
    public const FORM_CATEGORIES = [
        'Application Form',
        'Handbook',
        'Guideline',
    ];

    protected $fillable = [
        'title',
        'category',
        'document_number',
        'language',
        'description',
        'file_path',
        'file_url',
        'file_size',
        'published_date',
        'is_active',
    ];

    protected $casts = [
        'published_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function categoryLabel(): string
    {
        $translationKey = self::CATEGORIES[$this->category] ?? null;

        if ($translationKey === null) {
            return (string) $this->category;
        }

        return __('site.publications.categories.'.$translationKey);
    }

    /**
     * Get the download URL for the publication.
     */
    public function getFileUrlAttribute(?string $value): ?string
    {
        if ($this->file_path && $this->exists) {
            return route('publications.download', $this->id);
        }

        return $value;
    }
}
