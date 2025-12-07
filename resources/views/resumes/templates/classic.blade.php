@props(['resume'])

<div class="h-full bg-white text-gray-900 font-serif p-10 leading-relaxed text-sm">
    <!-- Header -->
    <div class="text-center border-b-2 border-gray-300 pb-6 mb-6">
        <h1 class="text-4xl font-bold uppercase tracking-wider mb-2">{{ $resume->title }}</h1>
        <div class="text-sm italic text-gray-600">
            user@example.com | 123-456-7890 | City, State
        </div>
    </div>

    <!-- Content -->
    <div class="space-y-6">
        <!-- Summary -->
        @foreach ($resume->sections->where('type', 'summary') as $section)
            <div>
                <h2 class="text-lg font-bold uppercase border-b border-gray-300 mb-2">{{ $section->title }}</h2>
                <p>{{ $section->items->first()->content['description'] ?? 'Summary text placeholder...' }}</p>
            </div>
        @endforeach

        <!-- Experience -->
        @foreach ($resume->sections->where('type', 'experience') as $section)
            <div>
                <h2 class="text-lg font-bold uppercase border-b border-gray-300 mb-2">{{ $section->title }}</h2>
                @foreach ($section->items as $item)
                    <div class="mb-4">
                        <div class="flex justify-between font-bold">
                            <span>{{ $item->content['title'] ?? 'Role' }}</span>
                            <span>2020 - Present</span>
                        </div>
                        <div class="italic text-gray-700">{{ $item->content['company'] ?? 'Company' }}</div>
                        <ul class="list-disc list-inside mt-1">
                            <li>Achievements...</li>
                        </ul>
                    </div>
                @endforeach
            </div>
        @endforeach

        <!-- Education -->
        @foreach ($resume->sections->where('type', 'education') as $section)
            <div>
                <h2 class="text-lg font-bold uppercase border-b border-gray-300 mb-2">{{ $section->title }}</h2>
                @foreach ($section->items as $item)
                    <div class="mb-2">
                        <div class="flex justify-between font-bold">
                            <span>{{ $item->content['school'] ?? 'University' }}</span>
                            <span>2019</span>
                        </div>
                        <div>{{ $item->content['degree'] ?? 'Degree' }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <!-- Skills -->
        @foreach ($resume->sections->where('type', 'skills') as $section)
            <div>
                <h2 class="text-lg font-bold uppercase border-b border-gray-300 mb-2">{{ $section->title }}</h2>
                <div class="flex flex-wrap gap-4">
                    @foreach ($section->items as $item)
                        <span>{{ $item->content['title'] ?? 'Skill' }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
