<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'resume_id',
        'type',
        'title',
        'order',
        'visible',
        'config',
    ];

    protected $casts = [
        'visible' => 'boolean',
        'config' => 'array',
    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class)->orderBy('order');
    }
}
