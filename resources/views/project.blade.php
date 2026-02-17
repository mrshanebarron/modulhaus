<x-layout :title="$project->title">
    {{-- Hero --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
            <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 text-gray-400 text-sm hover:text-white transition-colors mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                All Projects
            </a>
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-amber bg-opacity-20 text-amber uppercase">{{ $project->category }}</span>
                <span class="text-gray-500 text-sm">{{ $project->year }}</span>
            </div>
            <h1 class="font-serif text-3xl lg:text-5xl text-white mb-3">{{ $project->title }}</h1>
            <p class="text-gray-400 text-lg">{{ $project->location }}</p>
        </div>
    </section>

    {{-- Image placeholder --}}
    <section class="bg-gray-200">
        <div class="max-w-7xl mx-auto">
            <div class="aspect-video lg:aspect-auto lg:h-96 flex items-center justify-center">
                <div class="text-center text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm">Project photography — {{ $project->title }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Details --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2">
                    <h2 class="font-serif text-2xl text-steel mb-6">Project Overview</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">{{ $project->description }}</p>
                </div>
                <div class="bg-warm-dark rounded-xl p-6 h-fit">
                    <h3 class="font-bold text-steel mb-4">Project Details</h3>
                    <div class="space-y-4">
                        @foreach([
                            ['label' => 'Location', 'value' => $project->location],
                            ['label' => 'Category', 'value' => ucfirst($project->category)],
                            ['label' => 'Modules Used', 'value' => $project->modules_used],
                            ['label' => 'Total Area', 'value' => $project->area_sqm . ' m²'],
                            ['label' => 'Build Time', 'value' => $project->build_days . ' days'],
                            ['label' => 'Year', 'value' => $project->year],
                        ] as $detail)
                        <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-0">
                            <span class="text-sm text-gray-500">{{ $detail['label'] }}</span>
                            <span class="text-sm font-medium text-steel">{{ $detail['value'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related projects --}}
    @if($related->count())
    <section class="bg-warm-dark py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class="font-serif text-2xl text-steel mb-8">Related Projects</h2>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($related as $rel)
                <a href="{{ route('project', $rel) }}" class="group bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all flex">
                    <div class="w-40 bg-gray-200 flex-shrink-0 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-steel group-hover:text-amber transition-colors">{{ $rel->title }}</h3>
                        <p class="text-gray-400 text-sm mt-1">{{ $rel->location }}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-gray-400">
                            <span>{{ $rel->modules_used }} modules</span>
                            <span>{{ $rel->area_sqm }} m²</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layout>
