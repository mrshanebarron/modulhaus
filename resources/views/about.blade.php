<x-layout title="About Us">
    {{-- Hero --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">About Us</p>
                <h1 class="font-serif text-4xl lg:text-5xl text-white leading-tight mb-6">Building the future,<br>one module at a time.</h1>
                <p class="text-gray-400 text-lg leading-relaxed">ModulHaus was founded in 2017 in Wrocław, Poland, with a simple conviction: modular construction can deliver the same quality, comfort, and beauty as traditional building methods — faster, more sustainably, and at a fraction of the waste.</p>
            </div>
        </div>
    </section>

    {{-- Story --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="font-serif text-3xl text-steel mb-6">Our story</h2>
                    <div class="space-y-4 text-gray-600 leading-relaxed">
                        <p>What started as a two-person workshop producing basic site containers has grown into a full-service modular construction company with over 40 employees, a 3,500 m² factory, and projects delivered across Poland, Germany, and the Czech Republic.</p>
                        <p>Our co-founders — architect Marta Kowalska and structural engineer Tomasz Wiśniewski — saw that the housing crisis in Central Europe demanded new thinking. Traditional construction is slow, wasteful, and weather-dependent. Modular construction solves all three problems.</p>
                        <p>Today, we produce everything from emergency social containers to luxury family homes, all manufactured under controlled factory conditions with precision that site-built construction cannot match.</p>
                    </div>
                </div>
                <div class="bg-warm-dark rounded-2xl p-8 lg:p-12">
                    <div class="grid grid-cols-2 gap-8">
                        @foreach([
                            ['value' => '2017', 'label' => 'Founded'],
                            ['value' => '40+', 'label' => 'Team members'],
                            ['value' => '3,500m²', 'label' => 'Factory floor'],
                            ['value' => '72+', 'label' => 'Modules per year'],
                        ] as $stat)
                        <div>
                            <p class="text-2xl lg:text-3xl font-bold text-amber">{{ $stat['value'] }}</p>
                            <p class="text-gray-500 text-sm mt-1">{{ $stat['label'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="bg-warm-dark py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Our Values</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-steel">What drives us</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Quality Without Compromise', 'desc' => 'Every module passes 47 quality checkpoints before leaving our factory. We use only certified materials from European suppliers. Our welds are X-ray tested, our insulation exceeds EU energy standards.'],
                    ['title' => 'Speed With Precision', 'desc' => 'Factory-controlled manufacturing means no weather delays, no site waste, and consistent quality. A typical residential module is completed in 10-15 working days. On-site assembly takes hours, not months.'],
                    ['title' => 'Sustainability First', 'desc' => 'Modular construction generates 70% less waste than traditional building. Our modules are designed for disassembly and relocation. Steel frames are 100% recyclable. We offset our factory emissions annually.'],
                ] as $value)
                <div class="bg-white rounded-xl p-8 border border-gray-100">
                    <div class="w-1 h-8 bg-amber rounded-full mb-5"></div>
                    <h3 class="font-bold text-steel text-lg mb-3">{{ $value['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $value['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Leadership</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-steel">The people behind the modules</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                @foreach([
                    ['name' => 'Marta Kowalska', 'role' => 'Co-Founder & Head of Design', 'bio' => 'Licensed architect with 15 years of experience in sustainable design. Previously at JEMS Architekci. Leads all residential and commercial projects.'],
                    ['name' => 'Tomasz Wiśniewski', 'role' => 'Co-Founder & Technical Director', 'bio' => 'Structural engineer specializing in steel-frame modular systems. Holds patents on our thermal bridge solution. Oversees factory operations.'],
                    ['name' => 'Anna Nowak', 'role' => 'Head of Client Relations', 'bio' => 'Former project manager at Skanska. Manages client communication, project timelines, and delivery logistics across all active builds.'],
                ] as $person)
                <div class="text-center">
                    <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl font-bold text-gray-400">{{ collect(explode(' ', $person['name']))->map(fn($w) => strtoupper(substr($w, 0, 1)))->join('') }}</span>
                    </div>
                    <h3 class="font-bold text-steel">{{ $person['name'] }}</h3>
                    <p class="text-amber text-sm mb-3">{{ $person['role'] }}</p>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $person['bio'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 text-center">
            <h2 class="font-serif text-2xl text-white mb-4">Want to work with us?</h2>
            <p class="text-gray-400 mb-6">We are always looking for talented engineers, architects, and craftspeople.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-amber text-white font-medium px-8 py-3 rounded hover:bg-yellow-600 transition-colors">Get in Touch</a>
        </div>
    </section>
</x-layout>
