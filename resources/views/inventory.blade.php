<x-layout title="Inventory">

    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-10">
                <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-3">Collection</p>
                <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Current Inventory</h1>
                <p class="text-gray-500 text-sm">{{ $vehicles->count() }} vehicles available</p>
            </div>

            {{-- Filters --}}
            <div x-data="{
                make: 'all',
                body: 'all',
                sort: 'featured',
                minPrice: 0,
                maxPrice: 999999,
                get filtered() {
                    return true;
                }
            }" class="space-y-8">

                <div class="flex flex-wrap gap-3 items-center">
                    <select x-model="make" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-gold outline-none">
                        <option value="all">All Makes</option>
                        @foreach($makes as $m)
                        <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                    <select x-model="body" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-gold outline-none">
                        <option value="all">All Body Styles</option>
                        @foreach($bodyStyles as $b)
                        <option value="{{ $b }}">{{ $b }}</option>
                        @endforeach
                    </select>
                    <select x-model="sort" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:border-gold outline-none">
                        <option value="featured">Featured First</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="year">Newest First</option>
                        <option value="mileage">Lowest Mileage</option>
                    </select>
                </div>

                {{-- Vehicle Grid --}}
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($vehicles as $vehicle)
                    <div
                        x-show="(make === 'all' || make === '{{ $vehicle->make }}') && (body === 'all' || body === '{{ $vehicle->body_style }}')"
                        x-transition
                        data-price="{{ $vehicle->price }}"
                        data-year="{{ $vehicle->year }}"
                        data-mileage="{{ $vehicle->mileage }}"
                        data-featured="{{ $vehicle->is_featured ? '1' : '0' }}"
                    >
                        <a href="{{ route('vehicle', $vehicle) }}" class="group block bg-dark-card rounded-xl border border-dark-border overflow-hidden hover:border-gold/30 transition-all duration-300">
                            <div class="aspect-[16/10] bg-dark-muted relative overflow-hidden">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-dark-border opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                @if($vehicle->is_featured)
                                <div class="absolute top-3 left-3 bg-gold text-dark text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded">Featured</div>
                                @endif
                                @if($vehicle->status === 'sold')
                                <div class="absolute top-3 right-3 bg-red-900 text-red-200 text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded">Sold</div>
                                @endif
                            </div>
                            <div class="p-5">
                                <h3 class="font-serif text-white group-hover:text-gold transition-colors mb-1">{{ $vehicle->title }}</h3>
                                <div class="flex items-center gap-2 text-xs text-gray-500 mb-4">
                                    <span>{{ $vehicle->formatted_mileage }}</span>
                                    <span class="w-1 h-1 bg-dark-muted rounded-full"></span>
                                    <span>{{ $vehicle->exterior_color }}</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5 mb-4">
                                    <span class="text-[10px] text-gray-500 bg-dark px-2 py-0.5 rounded">{{ $vehicle->transmission }}</span>
                                    <span class="text-[10px] text-gray-500 bg-dark px-2 py-0.5 rounded">{{ $vehicle->fuel_type }}</span>
                                    <span class="text-[10px] text-gray-500 bg-dark px-2 py-0.5 rounded">{{ $vehicle->drivetrain }}</span>
                                </div>
                                <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                                    <span class="text-gold font-serif text-lg">{{ $vehicle->formatted_price }}</span>
                                    <span class="text-xs text-gray-600">{{ $vehicle->body_style }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

</x-layout>
