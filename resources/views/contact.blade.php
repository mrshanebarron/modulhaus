<x-layout title="Contact">
    {{-- Hero --}}
    <section class="bg-steel">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-24">
            <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-3">Contact Us</p>
            <h1 class="font-serif text-4xl lg:text-5xl text-white leading-tight mb-4">Let's build something<br>together.</h1>
            <p class="text-gray-400 text-lg max-w-2xl">Tell us about your project. We respond to all inquiries within 24 hours.</p>
        </div>
    </section>

    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                {{-- Form --}}
                <div class="lg:col-span-2">
                    @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                        <p class="text-green-800 text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-steel mb-1.5">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm focus:border-amber focus:ring-1 focus:ring-amber focus:ring-opacity-30 outline-none transition-colors bg-white">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-steel mb-1.5">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm focus:border-amber focus:ring-1 focus:ring-amber focus:ring-opacity-30 outline-none transition-colors bg-white">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-steel mb-1.5">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm focus:border-amber focus:ring-1 focus:ring-amber focus:ring-opacity-30 outline-none transition-colors bg-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-steel mb-1.5">Company</label>
                                <input type="text" name="company" value="{{ old('company') }}" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm focus:border-amber focus:ring-1 focus:ring-amber focus:ring-opacity-30 outline-none transition-colors bg-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-steel mb-1.5">What are you interested in? *</label>
                            <select name="interest" required class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm focus:border-amber outline-none bg-white">
                                <option value="">Select a category...</option>
                                <option value="social" {{ old('interest') === 'social' ? 'selected' : '' }}>Social Containers</option>
                                <option value="residential" {{ old('interest') === 'residential' ? 'selected' : '' }}>Residential Housing</option>
                                <option value="commercial" {{ old('interest') === 'commercial' ? 'selected' : '' }}>Commercial Spaces</option>
                                <option value="other" {{ old('interest') === 'other' ? 'selected' : '' }}>Other / General Inquiry</option>
                            </select>
                            @error('interest') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-steel mb-1.5">Tell us about your project *</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm focus:border-amber focus:ring-1 focus:ring-amber focus:ring-opacity-30 outline-none transition-colors bg-white resize-none">{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="bg-amber text-white font-medium px-8 py-3.5 rounded-lg hover:bg-yellow-600 transition-colors">Send Inquiry</button>
                    </form>
                </div>

                {{-- Contact info sidebar --}}
                <div class="space-y-6">
                    <div class="bg-warm-dark rounded-xl p-6">
                        <h3 class="font-bold text-steel mb-4">Visit Us</h3>
                        <div class="space-y-3 text-sm text-gray-600">
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-amber flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <div>
                                    <p class="font-medium text-steel">Factory & Office</p>
                                    <p>ul. Przemysłowa 47</p>
                                    <p>51-317 Wrocław, Poland</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-amber flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <div>
                                    <p class="font-medium text-steel">Email</p>
                                    <p>info@modulhaus.pl</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-amber flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <div>
                                    <p class="font-medium text-steel">Phone</p>
                                    <p>+48 71 234 56 78</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-warm-dark rounded-xl p-6">
                        <h3 class="font-bold text-steel mb-4">Office Hours</h3>
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex justify-between">
                                <span>Monday – Friday</span>
                                <span class="font-medium text-steel">8:00 – 17:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Saturday</span>
                                <span class="font-medium text-steel">9:00 – 13:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Sunday</span>
                                <span class="text-gray-400">Closed</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-steel rounded-xl p-6 text-center">
                        <p class="text-amber text-sm font-semibold uppercase tracking-wider mb-2">Factory Tours</p>
                        <p class="text-gray-400 text-sm">Want to see how we build? Schedule a visit to our Wrocław production facility.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
