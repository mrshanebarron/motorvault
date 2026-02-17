<x-layout title="Home">

    {{-- Hero --}}
    <section class="relative min-h-[85vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-dark via-dark-card to-dark"></div>
        <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2260%22><rect fill=%22none%22 width=%2260%22 height=%2260%22/><path d=%22M0 30h60M30 0v60%22 stroke=%22%23c9a96e%22 stroke-width=%220.5%22/></svg>')"></div>
        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-20">
            <div class="max-w-3xl">
                <p class="text-gold text-sm font-medium tracking-[0.2em] uppercase mb-6">Sarasota's Premier Collection</p>
                <h1 class="text-5xl md:text-7xl font-serif text-white leading-[1.1] mb-6">
                    Exceptional Cars<br>
                    <span class="text-gold italic">Deserve</span> to Be Driven
                </h1>
                <p class="text-gray-400 text-lg leading-relaxed mb-10 max-w-xl">Hand-selected luxury and performance vehicles, each with verified history and meticulous preparation. Not a dealership — a collection.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="/inventory" class="bg-gold text-dark font-semibold px-8 py-4 rounded hover:bg-gold-light transition-colors text-sm tracking-wide">Browse Collection</a>
                    <a href="/contact" class="border border-dark-muted text-white font-medium px-8 py-4 rounded hover:border-gold hover:text-gold transition-colors text-sm tracking-wide">Schedule a Viewing</a>
                </div>
            </div>
        </div>

        {{-- Stats bar --}}
        <div class="absolute bottom-0 left-0 right-0 border-t border-dark-border bg-dark/80 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-3 divide-x divide-dark-border">
                    <div class="py-6 text-center">
                        <p class="text-2xl font-serif text-gold">{{ $stats['vehicles'] }}</p>
                        <p class="text-xs text-gray-500 mt-1 tracking-wide uppercase">Available Now</p>
                    </div>
                    <div class="py-6 text-center">
                        <p class="text-2xl font-serif text-gold">{{ $stats['makes'] }}</p>
                        <p class="text-xs text-gray-500 mt-1 tracking-wide uppercase">Marques</p>
                    </div>
                    <div class="py-6 text-center">
                        <p class="text-2xl font-serif text-gold">{{ $stats['sold'] + $stats['vehicles'] }}</p>
                        <p class="text-xs text-gray-500 mt-1 tracking-wide uppercase">Cars Curated</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Vehicles --}}
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-3">Featured</p>
                    <h2 class="text-3xl md:text-4xl font-serif text-white">Current Highlights</h2>
                </div>
                <a href="/inventory" class="hidden sm:flex items-center gap-2 text-sm text-gold hover:text-gold-light transition-colors">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($featured as $vehicle)
                <a href="{{ route('vehicle', $vehicle) }}" class="group bg-dark-card rounded-xl border border-dark-border overflow-hidden hover:border-gold/30 transition-all duration-300">
                    <div class="aspect-[16/10] bg-dark-muted relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center text-dark-border">
                            <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        @if($vehicle->is_featured)
                        <div class="absolute top-3 left-3 bg-gold text-dark text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded">Featured</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-serif text-white text-lg group-hover:text-gold transition-colors">{{ $vehicle->title }}</h3>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-500 mb-4">
                            <span>{{ $vehicle->formatted_mileage }}</span>
                            <span class="w-1 h-1 bg-dark-muted rounded-full"></span>
                            <span>{{ $vehicle->exterior_color }}</span>
                            <span class="w-1 h-1 bg-dark-muted rounded-full"></span>
                            <span>{{ $vehicle->transmission }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                            <span class="text-gold font-serif text-xl">{{ $vehicle->formatted_price }}</span>
                            <span class="text-xs text-gray-600 uppercase tracking-wider">{{ $vehicle->body_style }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why MotorVault --}}
    <section class="py-20 bg-dark-card border-y border-dark-border">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-3">The Difference</p>
                <h2 class="text-3xl md:text-4xl font-serif text-white">Why MotorVault</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Hand-Selected', 'desc' => 'Every vehicle is personally inspected and chosen for its provenance, mechanical integrity, and character. We reject far more than we accept.', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['title' => 'Full Transparency', 'desc' => 'Complete service records, pre-purchase inspection reports, and verified ownership history. No surprises, no fine print, no games.', 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
                    ['title' => 'Concierge Service', 'desc' => 'From financing arrangement to enclosed transport delivery, we handle every detail. Private viewings available by appointment at our Sarasota showroom.', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                ] as $item)
                <div class="text-center">
                    <div class="w-14 h-14 mx-auto mb-5 bg-dark rounded-lg border border-dark-border flex items-center justify-center">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-serif text-white text-lg mb-3">{{ $item['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-24">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
            <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-4">Ready?</p>
            <h2 class="text-3xl md:text-5xl font-serif text-white mb-6">Find Your Next <span class="text-gold italic">Masterpiece</span></h2>
            <p class="text-gray-500 max-w-lg mx-auto mb-10">Browse our current collection or tell us what you're looking for. We source specific vehicles for clients with particular tastes.</p>
            <div class="flex justify-center gap-4">
                <a href="/inventory" class="bg-gold text-dark font-semibold px-8 py-4 rounded hover:bg-gold-light transition-colors text-sm">View Inventory</a>
                <a href="/contact" class="border border-dark-muted text-white font-medium px-8 py-4 rounded hover:border-gold transition-colors text-sm">Make a Request</a>
            </div>
        </div>
    </section>

</x-layout>
