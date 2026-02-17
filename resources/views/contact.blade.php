<x-layout title="Contact">

    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-12">

                {{-- Form --}}
                <div class="lg:col-span-3">
                    <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-3">Get in Touch</p>
                    <h1 class="text-3xl md:text-4xl font-serif text-white mb-3">Contact Us</h1>
                    <p class="text-gray-500 text-sm mb-8">Interested in a vehicle or have a specific request? We typically respond within a few hours during business hours.</p>

                    @if(session('success'))
                    <div class="bg-green-900/20 border border-green-800 text-green-400 text-sm rounded-lg p-4 mb-6">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        @if(request('vehicle'))
                        <input type="hidden" name="vehicle_id" value="{{ request('vehicle') }}">
                        @endif

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs text-gray-500 uppercase tracking-wider mb-2">Full Name *</label>
                                <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 bg-dark-card border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-gold outline-none transition-colors" placeholder="Your name">
                                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 uppercase tracking-wider mb-2">Email *</label>
                                <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 bg-dark-card border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-gold outline-none transition-colors" placeholder="your@email.com">
                                @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs text-gray-500 uppercase tracking-wider mb-2">Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 bg-dark-card border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-gold outline-none transition-colors" placeholder="(555) 000-0000">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 uppercase tracking-wider mb-2">Inquiry Type *</label>
                                <select name="type" required class="w-full px-4 py-3 bg-dark-card border border-dark-border rounded-lg text-sm text-gray-300 focus:border-gold outline-none transition-colors">
                                    <option value="general">General Inquiry</option>
                                    <option value="vehicle" {{ request('vehicle') ? 'selected' : '' }}>Vehicle Inquiry</option>
                                    <option value="financing">Financing</option>
                                    <option value="trade_in">Trade-In Valuation</option>
                                    <option value="consignment">Consignment</option>
                                    <option value="viewing">Schedule a Viewing</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs text-gray-500 uppercase tracking-wider mb-2">Message</label>
                            <textarea name="message" rows="5" class="w-full px-4 py-3 bg-dark-card border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-gold outline-none transition-colors resize-none" placeholder="Tell us about what you're looking for, or ask about a specific vehicle...">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="bg-gold text-dark font-semibold text-sm px-8 py-3.5 rounded hover:bg-gold-light transition-colors">Send Inquiry</button>
                    </form>
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <h3 class="font-serif text-white text-lg mb-4">Showroom</h3>
                        <div class="space-y-4 text-sm">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-gold mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <div>
                                    <p class="text-gray-300">1847 Tamiami Trail</p>
                                    <p class="text-gray-500">Sarasota, FL 34236</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-gold mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <div>
                                    <p class="text-gray-300">(941) 555-0182</p>
                                    <p class="text-gray-500">sales@motorvault.com</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-gold mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <p class="text-gray-300">Mon–Fri: 9am–7pm</p>
                                    <p class="text-gray-300">Saturday: 10am–5pm</p>
                                    <p class="text-gray-500">Sunday: By Appointment</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <h3 class="font-serif text-white text-lg mb-3">Selling Your Vehicle?</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-4">We offer consignment services for exceptional vehicles that meet our collection standards. Competitive commission rates and access to our buyer network.</p>
                        <p class="text-xs text-gray-600">Select "Consignment" as your inquiry type above to get started.</p>
                    </div>

                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <h3 class="font-serif text-white text-lg mb-3">Looking for Something Specific?</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Don't see what you're looking for in our current inventory? We source specific vehicles for clients. Tell us your ideal year, make, model, and specifications, and we'll find it.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>
