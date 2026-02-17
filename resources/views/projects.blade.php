<x-layout title="Projects">
    {{-- Hero --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-24">
            <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Our Projects</p>
            <h1 class="font-serif text-4xl lg:text-5xl text-white leading-tight mb-4">Built with precision.<br>Delivered with pride.</h1>
            <p class="text-gray-400 text-lg max-w-2xl">From emergency shelters to luxury homes — explore our portfolio of modular construction projects across Poland and Central Europe.</p>
        </div>
    </section>

    {{-- Filter tabs --}}
    <section class="bg-warm-dark border-b border-gray-200" x-data="{ filter: 'all' }">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex gap-6 py-4 overflow-x-auto">
                @foreach(['all' => 'All Projects', 'social' => 'Social', 'residential' => 'Residential', 'commercial' => 'Commercial'] as $key => $label)
                <button @click="filter = '{{ $key }}'" :class="filter === '{{ $key }}' ? 'text-amber border-amber' : 'text-gray-400 border-transparent hover:text-gray-600'" class="text-sm font-medium pb-2 border-b-2 transition-colors whitespace-nowrap">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        {{-- Projects grid --}}
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                <a href="{{ route('project', $project) }}" x-show="filter === 'all' || filter === '{{ $project->category }}'" x-transition class="group bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
                    <div class="aspect-video bg-gray-200 relative overflow-hidden">
                        <div class="absolute inset-0 bg-steel opacity-20 group-hover:opacity-10 transition-opacity"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="absolute top-3 left-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-white bg-opacity-90 text-steel capitalize">{{ $project->category }}</span>
                        </div>
                        @if($project->is_featured)
                        <div class="absolute top-3 right-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber text-white">Featured</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-steel group-hover:text-amber transition-colors">{{ $project->title }}</h3>
                        <p class="text-gray-400 text-sm mt-1">{{ $project->location }} &middot; {{ $project->year }}</p>
                        <p class="text-gray-500 text-sm mt-3 leading-relaxed line-clamp-2">{{ Str::limit($project->description, 120) }}</p>
                        <div class="flex items-center gap-4 mt-4 pt-4 border-t border-gray-50 text-xs text-gray-400">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                {{ $project->modules_used }} modules
                            </span>
                            <span>{{ $project->area_sqm }} m²</span>
                            <span>{{ $project->build_days }} days</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 text-center">
            <h2 class="font-serif text-2xl text-white mb-4">Have a project in mind?</h2>
            <p class="text-gray-400 mb-6">Let us show you what modular construction can do for your next build.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-amber text-white font-medium px-8 py-3 rounded hover:bg-yellow-600 transition-colors">Start a Conversation</a>
        </div>
    </section>
</x-layout>
