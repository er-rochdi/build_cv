<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Resume;
use App\Models\Section;
use App\Models\Item;
use Illuminate\Support\Collection;

use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ResumeBuilder extends Component
{
    public Resume $resume;
    public $activeSectionId = null;
    
    // We will keep sections in a collection for rendering
    public $sections; // This will need to be refreshed
    
    protected $rules = [
        'resume.title' => 'required|string|min:3',
        'resume.settings' => 'array',
        'sections.*.title' => 'required|string',
        'sections.*.visible' => 'boolean',
        // Dynamic validation for items would be complex here, 
        // we might better handle item updates individually.
    ];

    public function mount(Resume $resume)
    {
        $this->resume = $resume;
        
        // Ensure strictly owned by user
        if ($resume->user_id !== auth()->id()) {
            abort(403);
        }

        $this->refreshSections();

        // Initialize default sections if empty
        if ($this->sections->isEmpty()) {
            $this->initializeDefaultSections();
        }
    }

    public function refreshSections()
    {
        $this->sections = $this->resume->sections()->with('items')->orderBy('order')->get();
    }

    public function initializeDefaultSections()
    {
        // Standard sections
        $defaults = [
            ['type' => 'personal', 'title' => 'Personal Information'],
            ['type' => 'summary', 'title' => 'Professional Summary'],
            ['type' => 'experience', 'title' => 'Experience'],
            ['type' => 'education', 'title' => 'Education'],
            ['type' => 'skills', 'title' => 'Skills'],
        ];

        foreach ($defaults as $index => $def) {
            $this->resume->sections()->create([
                'type' => $def['type'],
                'title' => $def['title'],
                'order' => $index,
                'visible' => true,
                'config' => [],
            ]);
        }

        $this->refreshSections();
    }

    public function addSection($type)
    {
        $maxOrder = $this->sections->max('order') ?? 0;
        
        $this->resume->sections()->create([
            'type' => $type,
            'title' => ucfirst($type),
            'order' => $maxOrder + 1,
            'visible' => true,
        ]);

        $this->refreshSections();
    }

    public function removeSection($sectionId)
    {
        $this->resume->sections()->where('id', $sectionId)->delete();
        $this->refreshSections();
    }

    public function updateSectionOrder($list)
    {
        // $list is array of ['value' => id, 'order' => new_order] or just sorted IDs if using simple sortable
        // Assuming simple SortableJS which sends ordered IDs
        
        foreach ($list as $index => $id) {
            Section::where('id', $id)->update(['order' => $index]);
        }
        
        $this->refreshSections();
    }

    public function addItem($sectionId)
    {
        $section = $this->sections->find($sectionId);
        if ($section) {
            $section->items()->create([
                'content' => [], // Empty content, filled by form
                'visible' => true,
                'order' => $section->items->count(),
            ]);
            $this->refreshSections();
        }
    }

    public function removeItem($itemId)
    {
        Item::destroy($itemId);
        $this->refreshSections();
    }

    // Auto-save specific fields
    public function updated($propertyName)
    {
        // If updating resume properties
        if (str_starts_with($propertyName, 'resume.')) {
           $this->resume->save(); 
        }
    }

    public function saveItem($itemId, $content)
    {
        $item = Item::find($itemId);
        if ($item) {
            $item->content = $content;
            $item->save();
        }
    }

    public function render()
    {
        return view('livewire.resume-builder');
    }
}
