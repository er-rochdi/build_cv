<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Template;
use App\Models\Section;

class Resume extends Model
{
    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'slug',
        'settings',
        'is_public',
        'public_slug',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_public' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }
}
