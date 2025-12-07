@props(['resume'])

<div class="h-full bg-white text-gray-800 font-sans p-12 text-sm">
    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-3xl font-light mb-1">{{ $resume->title }}</h1>
        <div class="text-gray-500 text-xs tracking-wide">
            USER@EXAMPLE.COM &bull; 123.456.7890
        </div>
    </div>

    <!-- Two Columns for Content -->
    <div class="grid grid-cols-4 gap-8">
        <!-- Left Column (Skills, Contact) -->
        <div class="col-span-1 space-y-8">
            @foreach ($resume->sections->where('type', 'skills') as $section)
                <div>
                    <h3 class="font-bold text-xs uppercase text-gray-400 mb-3 tracking-wider">{{ $section->title }}</h3>
                    <ul class="space-y-1">
                        @foreach ($section->items as $item)
                            <li>{{ $item->content['title'] ?? 'Skill' }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <!-- Right Column (Experience, Education) -->
        <div class="col-span-3 space-y-8">
            @foreach ($resume->sections->where('type', 'experience') as $section)
                <div>
                    <h3 class="font-bold text-xs uppercase text-gray-400 mb-4 tracking-wider">{{ $section->title }}</h3>
                    <div class="space-y-6">
                        @foreach ($section->items as $item)
                            <div>
                                <h4 class="font-bold">{{ $item->content['title'] ?? 'Role' }}</h4>
                                <div class="text-gray-500 text-xs mb-1">{{ $item->content['company'] ?? 'Company' }} /
                                    2020 - Present</div>
                                <p class="text-gray-600">Description of the role and achievements goes here.</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @foreach ($resume->sections->where('type', 'education') as $section)
                <div>
                    <h3 class="font-bold text-xs uppercase text-gray-400 mb-4 tracking-wider">{{ $section->title }}</h3>
                    <div class="space-y-4">
                        @foreach ($section->items as $item)
                            <div>
                                <h4 class="font-bold">{{ $item->content['degree'] ?? 'Degree' }}</h4>
                                <div class="text-gray-500 text-xs">{{ $item->content['school'] ?? 'University' }} / 2019
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
