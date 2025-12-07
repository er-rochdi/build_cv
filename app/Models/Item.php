<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'section_id',
        'content',
        'order',
        'visible',
    ];

    protected $casts = [
        'content' => 'array',
        'visible' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
