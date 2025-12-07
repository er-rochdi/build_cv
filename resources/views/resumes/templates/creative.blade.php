@props(['resume'])

<div class="h-full bg-slate-50 text-slate-900 font-sans flex">
    <!-- Left Banner -->
    <div class="w-20 bg-indigo-600 flex flex-col items-center py-10 space-y-8 text-white">
        <div class="text-2xl font-bold bg-white text-indigo-600 w-12 h-12 rounded flex items-center justify-center">
            {{ substr($resume->title, 0, 1) }}
        </div>
        <!-- Icons or decorations -->
    </div>

    <div class="flex-1 p-10">
        <div class="border-b-4 border-indigo-600 pb-4 mb-8">
            <h1 class="text-5xl font-black text-indigo-900">{{ $resume->title }}</h1>
            <p class="text-xl text-indigo-500 font-medium">Creative Professional</p>
        </div>

        <div class="grid grid-cols-2 gap-10">
            @foreach ($resume->sections->where('type', 'experience') as $section)
                <div class="col-span-2">
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">{{ $section->title }}</h2>
                    <div class="grid grid-cols-2 gap-6">
                        @foreach ($section->items as $item)
                            <div class="bg-white p-4 rounded shadow-sm border-l-4 border-indigo-500">
                                <h3 class="font-bold text-lg">{{ $item->content['title'] ?? 'Role' }}</h3>
                                <div class="text-indigo-500 font-medium">{{ $item->content['company'] ?? 'Company' }}
                                </div>
                                <p class="text-sm text-slate-600 mt-2">Brief description...</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @foreach ($resume->sections->where('type', 'skills') as $section)
                <div class="col-span-1">
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">{{ $section->title }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($section->items as $item)
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full font-bold text-sm">
                                #{{ $item->content['title'] ?? 'Skill' }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @foreach ($resume->sections->where('type', 'education') as $section)
                <div class="col-span-1">
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">{{ $section->title }}</h2>
                    @foreach ($section->items as $item)
                        <div class="mb-2">
                            <div class="font-bold">{{ $item->content['school'] ?? 'School' }}</div>
                            <div class="text-slate-500">{{ $item->content['degree'] ?? 'Degree' }}</div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
