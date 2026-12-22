<?php

namespace App\Models;

use App\Support\LocalizedText;
use Illuminate\Database\Eloquent\Model;

class ImportantNotice extends Model
{
    protected $fillable = [
        'message_en',
        'message_si',
        'message_ta',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function localizedMessage(): string
    {
        $locale = in_array(app()->getLocale(), ['si', 'ta'], true) ? app()->getLocale() : 'en';

        return LocalizedText::value($this->{'message_'.$locale}, $this->message_en);
    }
}
