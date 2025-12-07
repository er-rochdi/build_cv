@props(['resume'])

@php
    $color = $resume->settings['color'] ?? '#1f2937'; // Default gray-800
@endphp

<div class="h-full bg-white text-gray-800 font-sans flex text-sm leading-snug">
    <!-- Sidebar -->
    <div class="w-1/3 text-white p-6 flex flex-col" style="background-color: {{ $color }}">
        <div class="mb-6 text-center">
            <!-- Initials or Photo -->
            <div
                class="w-24 h-24 mx-auto bg-white/20 rounded-full flex items-center justify-center text-3xl font-bold mb-4">
                {{ substr($resume->title, 0, 1) }}
            </div>
            <h1 class="text-2xl font-bold uppercase tracking-widest">{{ $resume->title }}</h1>
            <p class="text-gray-400 mt-2">Professional Title</p>
        </div>

        <!-- Contact Info (from Personal Section usually) -->
        <div class="mb-6">
            <h3 class="text-xs font-bold uppercase border-b border-gray-600 pb-1 mb-2">Contact</h3>
            <ul class="space-y-2 text-xs text-gray-300">
                <li>user@example.com</li>
                <li>+1 234 567 890</li>
                <li>City, Country</li>
            </ul>
        </div>

        <!-- Skills Section -->
        @foreach ($resume->sections->where('type', 'skills') as $section)
            <div class="mb-6">
                <h3 class="text-xs font-bold uppercase border-b border-gray-600 pb-1 mb-2">{{ $section->title }}</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($section->items as $item)
                        <span
                            class="bg-gray-700 px-2 py-1 rounded text-xs">{{ $item->content['title'] ?? 'Skill' }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Main Content -->
    <div class="w-2/3 p-8">
        <!-- Summary -->
        @foreach ($resume->sections->where('type', 'summary') as $section)
            <div class="mb-6">
                <h2 class="text-lg font-bold uppercase text-gray-800 border-b-2 border-gray-800 mb-3">
                    {{ $section->title }}</h2>
                <div class="text-gray-600">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.</p>
                </div>
            </div>
        @endforeach

        <!-- Experience -->
        @foreach ($resume->sections->where('type', 'experience') as $section)
            <div class="mb-6">
                <h2 class="text-lg font-bold uppercase text-gray-800 border-b-2 border-gray-800 mb-3">
                    {{ $section->title }}</h2>
                @foreach ($section->items as $item)
                    <div class="mb-4">
                        <div class="flex justify-between items-baseline mb-1">
                            <h3 class="font-bold text-md">{{ $item->content['title'] ?? 'Job Title' }}</h3>
                            <span class="text-xs text-gray-500">2020 - Present</span>
                        </div>
                        <div class="text-sm font-semibold text-gray-600 mb-1">
                            {{ $item->content['company'] ?? 'Company Name' }}</div>
                        <ul class="list-disc list-inside text-gray-600 text-xs">
                            <li>Achievements and responsibilities...</li>
                            <li>Led a team of ...</li>
                        </ul>
                    </div>
                @endforeach
            </div>
        @endforeach

        <!-- Education -->
        @foreach ($resume->sections->where('type', 'education') as $section)
            <div class="mb-6">
                <h2 class="text-lg font-bold uppercase text-gray-800 border-b-2 border-gray-800 mb-3">
                    {{ $section->title }}</h2>
                @foreach ($section->items as $item)
                    <div class="mb-2">
                        <div class="flex justify-between">
                            <h3 class="font-bold">{{ $item->content['degree'] ?? 'Degree' }}</h3>
                            <span class="text-xs text-gray-500">2016 - 2020</span>
                        </div>
                        <div class="text-gray-600 text-xs">{{ $item->content['school'] ?? 'University' }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <!-- Other Sections -->
        @foreach ($resume->sections->whereNotIn('type', ['personal', 'summary', 'experience', 'education', 'skills']) as $section)
            <div class="mb-6">
                <h2 class="text-lg font-bold uppercase text-gray-800 border-b-2 border-gray-800 mb-3">
                    {{ $section->title }}</h2>
                @foreach ($section->items as $item)
                    <div class="mb-1 text-gray-600 text-sm">- {{ $item->content['description'] ?? 'Item' }}</div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
