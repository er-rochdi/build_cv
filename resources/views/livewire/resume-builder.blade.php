<div class="h-screen flex flex-col bg-gray-50 dark:bg-gray-900">
    <!-- Toolbar -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm print:hidden">
        <div class="px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <div class="h-6 w-px bg-gray-300 dark:bg-gray-600"></div>
                <input type="text" wire:model.blur="resume.title"
                    class="bg-transparent border-none font-bold text-xl text-gray-900 dark:text-white focus:ring-0 focus:outline-none"
                    placeholder="Resume Title">
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Auto-saved
                </span>
                <button onclick="window.print()"
                    class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                    </svg>
                    Export PDF
                </button>
            </div>
        </div>
    </div>

    <div class="flex-1 flex overflow-hidden">
        <!-- Editor Sidebar -->
        <div
            class="w-1/3 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 overflow-y-auto print:hidden">
            <div class="p-6 space-y-6">

                <!-- Design Settings -->
                <div
                    class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-xl p-5 border border-indigo-100 dark:border-indigo-800">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                        <h3 class="font-bold text-gray-900 dark:text-white">Design Settings</h3>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Primary
                            Color</label>
                        <input type="color" wire:model.blur="resume.settings.color"
                            class="w-full h-12 cursor-pointer rounded-lg border-2 border-white dark:border-gray-700 shadow-sm">
                    </div>
                </div>

                <!-- Sections -->
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Resume Sections
                    </h3>

                    <div class="space-y-3" wire:sortable="updateSectionOrder">
                        @foreach ($sections as $section)
                            <div wire:key="section-{{ $section->id }}" wire:sortable.item="{{ $section->id }}"
                                class="bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden hover:border-indigo-300 dark:hover:border-indigo-700 transition-colors">

                                <!-- Section Header -->
                                <div class="p-4 flex justify-between items-center cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                                    wire:click="$set('activeSectionId', {{ $activeSectionId === $section->id ? 'null' : $section->id }})">
                                    <div class="flex items-center gap-3">
                                        <span wire:sortable.handle
                                            class="cursor-move text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M7 2a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2V4a2 2 0 00-2-2H7zm3 14a1 1 0 100-2 1 1 0 000 2zm0-4a1 1 0 100-2 1 1 0 000 2zm0-4a1 1 0 100-2 1 1 0 000 2z" />
                                            </svg>
                                        </span>
                                        <span
                                            class="font-semibold text-gray-900 dark:text-white">{{ $section->title }}</span>
                                        <span
                                            class="text-xs bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 px-2 py-1 rounded-full">
                                            {{ $section->items->count() }} items
                                        </span>
                                    </div>
                                    <button wire:click.stop="removeSection({{ $section->id }})"
                                        class="text-red-400 hover:text-red-600 dark:hover:text-red-300 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Section Content -->
                                <div x-show="$wire.activeSectionId === {{ $section->id }}"
                                    class="p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">

                                    @if ($section->type === 'personal')
                                        <div class="text-sm text-gray-500 dark:text-gray-400 italic">
                                            Personal information section (customize in template)
                                        </div>
                                    @else
                                        <div class="space-y-3">
                                            @foreach ($section->items as $item)
                                                <div wire:key="item-{{ $item->id }}"
                                                    class="bg-gray-50 dark:bg-gray-900 rounded-lg p-3 border border-gray-200 dark:border-gray-700">
                                                    <div class="flex justify-between items-center mb-2">
                                                        <span
                                                            class="text-xs font-semibold text-gray-500 dark:text-gray-400">Item
                                                            #{{ $loop->iteration }}</span>
                                                        <button wire:click="removeItem({{ $item->id }})"
                                                            class="text-red-400 hover:text-red-600 text-xs">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <input type="text" placeholder="Title / Position / Skill"
                                                        class="w-full rounded-lg text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring-indigo-500"
                                                        value="{{ $item->content['title'] ?? '' }}">
                                                </div>
                                            @endforeach
                                        </div>
                                        <button wire:click="addItem({{ $section->id }})"
                                            class="mt-3 w-full text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 font-medium flex items-center justify-center gap-2 py-2 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg hover:border-indigo-400 dark:hover:border-indigo-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                            Add Item
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Add Section -->
                <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="font-semibold text-gray-700 dark:text-gray-300 mb-3 text-sm">Add New Section</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <button wire:click="addSection('experience')"
                            class="bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                            Experience
                        </button>
                        <button wire:click="addSection('education')"
                            class="bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 hover:bg-purple-100 dark:hover:bg-purple-900/50 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                            Education
                        </button>
                        <button wire:click="addSection('skills')"
                            class="bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 hover:bg-pink-100 dark:hover:bg-pink-900/50 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                            Skills
                        </button>
                        <button wire:click="addSection('custom')"
                            class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                            Custom
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Preview Area -->
        <div
            class="flex-1 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-800 p-8 overflow-y-auto flex justify-center print:w-full print:p-0 print:bg-white print:overflow-visible">
            <div
                class="bg-white text-black shadow-2xl w-[210mm] min-h-[297mm] transform scale-95 origin-top print:transform-none print:w-full print:shadow-none">
                @if ($resume->template && view()->exists($resume->template->view_path))
                    @include($resume->template->view_path, ['resume' => $resume])
                @else
                    <div class="p-10 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-semibold">Template not found</p>
                        <p class="text-sm mt-1">Please select a valid template</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>
