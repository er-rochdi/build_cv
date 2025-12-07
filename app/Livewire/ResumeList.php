<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Resume;
use App\Models\Template;
use Illuminate\Support\Str;

class ResumeList extends Component
{
    public $showCreateModal = false;
    public $title = '';
    public $selectedTemplate = null;

    protected $rules = [
        'title' => 'required|min:3',
        'selectedTemplate' => 'required|exists:templates,id',
    ];

    public function render()
    {
        return view('livewire.resume-list', [
            'resumes' => auth()->user()->resumes()->with('template')->latest()->get(),
            'templates' => Template::where('is_active', true)->get(),
        ]);
    }

    public function createResume()
    {
        $this->validate();

        $resume = auth()->user()->resumes()->create([
            'title' => $this->title,
            'template_id' => $this->selectedTemplate,
            'slug' => Str::slug($this->title) . '-' . Str::random(6),
            'settings' => [],
        ]);

        $this->showCreateModal = false;
        $this->reset(['title', 'selectedTemplate']);

        return redirect()->route('resumes.edit', $resume);
    }

    public function deleteResume($id)
    {
        auth()->user()->resumes()->findOrFail($id)->delete();
    }
}
