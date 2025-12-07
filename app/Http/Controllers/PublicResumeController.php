<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;

class PublicResumeController extends Controller
{
    public function show(string $slug)
    {
        $resume = Resume::with(['sections.items', 'template'])
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                      ->orWhere('public_slug', $slug);
            })
            ->where('is_public', true)
            ->firstOrFail();

        return view('resumes.show', ['resume' => $resume]);
    }
}
