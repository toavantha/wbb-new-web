<?php

namespace App\Models;

use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroSlide extends Model
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    /**
     * Ken Burns motions the homepage slideshow can play.
     *
     * @var array<string, string>
     */
    public const MOTIONS = [
        'zoom-in' => 'Zoom in',
        'zoom-out' => 'Zoom out',
        'pan-right' => 'Pan right',
        'pan-up' => 'Pan up',
    ];

    protected $fillable = [
        'image_path',
        'motion',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): ?string
    {
        if ($this->image_path === null) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        if (Str::startsWith($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function kenBurnsMotion(): string
    {
        return array_key_exists($this->motion, self::MOTIONS) ? $this->motion : 'zoom-in';
    }

    public function motionLabel(): string
    {
        return self::MOTIONS[$this->kenBurnsMotion()];
    }

    public function isUploadedFile(): bool
    {
        return $this->image_path !== null
            && ! Str::startsWith($this->image_path, ['images/', 'http://', 'https://']);
    }
}
