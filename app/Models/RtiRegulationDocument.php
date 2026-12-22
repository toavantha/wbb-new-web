<?php

namespace App\Models;

use Database\Factories\RtiRegulationDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RtiRegulationDocument extends Model
{
    /** @use HasFactory<RtiRegulationDocumentFactory> */
    use HasFactory;

    public const LOCALES = ['en', 'si', 'ta'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'locale',
        'title',
        'file_path',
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
}
