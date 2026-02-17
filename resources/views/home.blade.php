<x-layout title="Modular Containers & Residential Housing">
    {{-- Hero --}}
    <section class="bg-steel relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%239C92AC&quot; fill-opacity=&quot;0.3&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
        </div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-36 relative">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 bg-amber bg-opacity-20 text-amber text-xs font-semibold px-3 py-1.5 rounded-full mb-6 uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 bg-amber rounded-full"></span>
                    Built in Poland &middot; Delivered Across Europe
                </div>
                <h1 class="font-serif text-4xl lg:text-6xl text-white leading-tight mb-6">
                    Modular buildings<br>
                    <span class="text-amber">engineered for life.</span>
                </h1>
                <p class="text-gray-400 text-lg lg:text-xl leading-relaxed mb-10 max-w-2xl">From social containers to luxury residential homes — we design, manufacture, and deliver modular structures that meet the highest European standards.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('projects') }}" class="bg-amber text-white font-medium px-8 py-3.5 rounded hover:bg-yellow-600 transition-colors">View Our Projects</a>
                    <a href="{{ route('contact') }}" class="border border-gray-600 text-gray-300 font-medium px-8 py-3.5 rounded hover:border-gray-400 hover:text-white transition-colors">Request a Quote</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats bar --}}
    <section class="bg-steel-light border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <p class="text-3xl lg:text-4xl font-bold text-amber">{{ $stats['projects'] }}</p>
                    <p class="text-gray-400 text-sm mt-1">Projects Completed</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl lg:text-4xl font-bold text-amber">{{ $stats['modules'] }}+</p>
                    <p class="text-gray-400 text-sm mt-1">Modules Delivered</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl lg:text-4xl font-bold text-amber">{{ number_format($stats['area']) }}m²</p>
                    <p class="text-gray-400 text-sm mt-1">Total Area Built</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl lg:text-4xl font-bold text-amber">8+</p>
                    <p class="text-gray-400 text-sm mt-1">Years Experience</p>
                </div>
            </div>
        </div>
    </section>

    {{-- What We Build --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">What We Build</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-steel">Three pillars of modular construction</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Social Containers', 'desc' => 'Community centers, emergency shelters, medical stations, and worker housing. Rapid deployment for public infrastructure needs.', 'color' => 'blue'],
                    ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'title' => 'Residential Homes', 'desc' => 'From compact studios to luxury villas. Energy-efficient modular homes that match or exceed traditional construction quality.', 'color' => 'green'],
                    ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'title' => 'Commercial Spaces', 'desc' => 'Offices, coworking hubs, retail spaces, and pop-up venues. Flexible commercial structures for modern business needs.', 'color' => 'purple'],
                ] as $pillar)
                <div class="bg-white rounded-xl p-8 border border-gray-100 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-{{ $pillar['color'] }}-50 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-{{ $pillar['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $pillar['icon'] }}"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-steel mb-2">{{ $pillar['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Projects --}}
    <section class="bg-warm-dark py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Featured Work</p>
                    <h2 class="font-serif text-3xl lg:text-4xl text-steel">Recent projects</h2>
                </div>
                <a href="{{ route('projects') }}" class="hidden sm:flex items-center gap-2 text-sm font-medium text-amber hover:text-yellow-700 transition-colors">
                    View all projects
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($featured as $project)
                <a href="{{ route('project', $project) }}" class="group bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
                    <div class="aspect-video bg-gray-200 relative overflow-hidden">
                        <div class="absolute inset-0 bg-steel opacity-20 group-hover:opacity-10 transition-opacity"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="absolute top-3 left-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-white bg-opacity-90 text-steel capitalize">{{ $project->category }}</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-steel group-hover:text-amber transition-colors">{{ $project->title }}</h3>
                        <p class="text-gray-400 text-sm mt-1">{{ $project->location }}</p>
                        <div class="flex items-center gap-4 mt-3 text-xs text-gray-400">
                            <span>{{ $project->modules_used }} modules</span>
                            <span>{{ $project->area_sqm }} m²</span>
                            <span>{{ $project->build_days }} days</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">How It Works</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-steel">From concept to keys in weeks</h2>
            </div>
            <div class="grid md:grid-cols-4 gap-8">
                @foreach([
                    ['step' => '01', 'title' => 'Consultation', 'desc' => 'We discuss your requirements, budget, and timeline. Our architects create an initial concept.'],
                    ['step' => '02', 'title' => 'Design', 'desc' => 'Full architectural plans, 3D visualization, and material selection. You approve every detail.'],
                    ['step' => '03', 'title' => 'Manufacturing', 'desc' => 'Modules are built in our climate-controlled factory with rigorous quality control at every stage.'],
                    ['step' => '04', 'title' => 'Delivery & Assembly', 'desc' => 'Modules are transported and assembled on-site. Connections, finishing, and handover.'],
                ] as $step)
                <div class="relative">
                    <span class="text-5xl font-bold text-gray-100">{{ $step['step'] }}</span>
                    <h3 class="font-bold text-steel mt-2 mb-2">{{ $step['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 text-center">
            <h2 class="font-serif text-3xl lg:text-4xl text-white mb-4">Ready to build with modules?</h2>
            <p class="text-gray-400 text-lg max-w-xl mx-auto mb-8">Tell us about your project and receive a free consultation and estimate within 48 hours.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-amber text-white font-medium px-10 py-4 rounded hover:bg-yellow-600 transition-colors text-lg">Start Your Project</a>
        </div>
    </section>
</x-layout>
