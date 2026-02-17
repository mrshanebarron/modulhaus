<x-layout title="Why Modules?">
    {{-- Hero --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Why Modules?</p>
                <h1 class="font-serif text-4xl lg:text-5xl text-white leading-tight mb-6">The future of construction<br>is already here.</h1>
                <p class="text-gray-400 text-lg leading-relaxed">Modular construction is not a compromise. It is an evolution — delivering faster timelines, lower costs, higher quality, and dramatically less environmental impact than traditional building methods.</p>
            </div>
        </div>
    </section>

    {{-- Comparison --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-3xl lg:text-4xl text-steel">Modular vs. Traditional</h2>
                <p class="text-gray-500 mt-3">Side-by-side comparison for a typical 200 m² residential build</p>
            </div>
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                    <div class="grid grid-cols-3 bg-gray-50 text-sm font-semibold">
                        <div class="px-6 py-4 text-gray-500">Factor</div>
                        <div class="px-6 py-4 text-amber text-center">Modular</div>
                        <div class="px-6 py-4 text-gray-400 text-center">Traditional</div>
                    </div>
                    @foreach([
                        ['factor' => 'Construction Time', 'modular' => '4–8 weeks', 'traditional' => '6–12 months'],
                        ['factor' => 'Weather Dependency', 'modular' => 'None (factory built)', 'traditional' => 'High — delays common'],
                        ['factor' => 'Waste Generated', 'modular' => '~5% of materials', 'traditional' => '~15–20% of materials'],
                        ['factor' => 'Quality Control', 'modular' => '47-point factory QC', 'traditional' => 'On-site inspection'],
                        ['factor' => 'Energy Efficiency', 'modular' => 'A+ rating standard', 'traditional' => 'Varies significantly'],
                        ['factor' => 'Relocation Possible', 'modular' => 'Yes — designed for it', 'traditional' => 'No — permanent'],
                        ['factor' => 'CO₂ Footprint', 'modular' => '40–50% lower', 'traditional' => 'Baseline'],
                        ['factor' => 'Cost Predictability', 'modular' => 'Fixed factory pricing', 'traditional' => 'Frequent overruns'],
                    ] as $row)
                    <div class="grid grid-cols-3 border-t border-gray-50 text-sm">
                        <div class="px-6 py-4 font-medium text-steel">{{ $row['factor'] }}</div>
                        <div class="px-6 py-4 text-gray-600 text-center bg-amber bg-opacity-5">{{ $row['modular'] }}</div>
                        <div class="px-6 py-4 text-gray-400 text-center">{{ $row['traditional'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Benefits deep dive --}}
    <section class="bg-warm-dark py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Key Advantages</p>
                <h2 class="font-serif text-3xl lg:text-4xl text-steel">Why our clients choose modular</h2>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                @foreach([
                    ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Speed to Occupancy', 'desc' => 'While traditional construction battles weather, permits, and coordination delays, our modules are manufactured in parallel with site preparation. The moment foundations are ready, modules arrive and are assembled in days — not months. Average project completion: 60% faster than conventional builds.'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Consistent Quality', 'desc' => 'Factory-controlled conditions eliminate the variables of on-site construction. Every weld, every seal, every connection is made under optimal conditions by specialized technicians. Our rejection rate is under 0.3% — compared to the industry average of 5-8% for traditional builds.'],
                    ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Environmental Responsibility', 'desc' => 'Modular construction generates 70% less construction waste. Materials are ordered precisely, cut with CNC accuracy, and offcuts are recycled within the factory. Our modules can be disassembled and relocated, extending building life. Steel frames are infinitely recyclable.'],
                    ['icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Cost Transparency', 'desc' => 'Fixed factory pricing means no surprises. Traditional construction overruns average 20-30% of the original budget. Our contracts are fixed-price with clearly defined scope. You know the cost before the first module is built.'],
                ] as $benefit)
                <div class="bg-white rounded-xl p-8 border border-gray-100">
                    <div class="w-12 h-12 bg-amber bg-opacity-10 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $benefit['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-bold text-steel text-lg mb-3">{{ $benefit['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $benefit['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="py-20 lg:py-28" x-data="{ open: null }">
        <div class="max-w-3xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Common Questions</p>
                <h2 class="font-serif text-3xl text-steel">Frequently asked</h2>
            </div>
            <div class="space-y-3">
                @foreach([
                    ['q' => 'Are modular buildings as durable as traditional construction?', 'a' => 'Yes. Our steel-frame modules are engineered to the same structural standards as conventional buildings, and in many cases exceed them. The factory-controlled welding and sealing process produces more consistent results than on-site construction. Our residential modules carry a 30-year structural warranty.'],
                    ['q' => 'Can modular buildings be customized?', 'a' => 'Absolutely. While we use standardized module dimensions for efficiency, the interior layout, exterior finishes, window placement, and all fixtures are fully customizable. Our architects work with you to create a design that matches your vision within the modular framework.'],
                    ['q' => 'What about building permits?', 'a' => 'Modular buildings require the same permits as traditional construction. We handle the full permitting process as part of our service, including structural calculations, energy performance certificates, and all required documentation for Polish and EU building authorities.'],
                    ['q' => 'Can modules be relocated later?', 'a' => 'Yes — this is one of the key advantages of modular construction. Our modules are designed with standardized connections that can be disconnected, transported, and reassembled at a new location. This is particularly valuable for social containers, temporary facilities, and organizations that may change locations.'],
                    ['q' => 'What is the typical cost per square meter?', 'a' => 'Costs vary by specification, but for a fully finished residential module, expect approximately 4,500–6,500 PLN per m². Social containers start from around 3,000 PLN per m². Commercial specifications are quoted per project. All pricing is fixed at contract signing.'],
                ] as $i => $faq)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full flex items-center justify-between px-6 py-4 text-left">
                        <span class="font-medium text-steel text-sm">{{ $faq['q'] }}</span>
                        <svg :class="open === {{ $i }} && 'rotate-180'" class="w-5 h-5 text-gray-400 flex-shrink-0 ml-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-transition class="px-6 pb-4">
                        <p class="text-gray-500 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 text-center">
            <h2 class="font-serif text-2xl text-white mb-4">Convinced? Let's talk.</h2>
            <p class="text-gray-400 mb-6">Get a free consultation and see how modular construction fits your project.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-amber text-white font-medium px-8 py-3 rounded hover:bg-yellow-600 transition-colors">Request a Quote</a>
        </div>
    </section>
</x-layout>
