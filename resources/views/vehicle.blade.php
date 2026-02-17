<x-layout title="{{ $vehicle->title }}">

    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-8">
                <a href="/" class="hover:text-gold transition-colors">Home</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="/inventory" class="hover:text-gold transition-colors">Inventory</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gray-400">{{ $vehicle->title }}</span>
            </div>

            <div class="grid lg:grid-cols-5 gap-8">

                {{-- Main Image Area --}}
                <div class="lg:col-span-3">
                    <div class="aspect-[16/10] bg-dark-card rounded-xl border border-dark-border flex items-center justify-center mb-4">
                        <div class="text-center">
                            <svg class="w-20 h-20 text-dark-border opacity-30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs text-gray-600">Vehicle photos available at showroom</p>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="bg-dark-card rounded-xl border border-dark-border p-6 mb-6">
                        <h2 class="font-serif text-white text-lg mb-4">About This Vehicle</h2>
                        <p class="text-gray-400 text-sm leading-relaxed">{{ $vehicle->description }}</p>
                    </div>

                    {{-- Features --}}
                    @if($vehicle->features)
                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <h2 class="font-serif text-white text-lg mb-4">Key Features</h2>
                        <div class="grid sm:grid-cols-2 gap-2">
                            @foreach($vehicle->features as $feature)
                            <div class="flex items-center gap-2 text-sm text-gray-400">
                                <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ $feature }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Price & Status --}}
                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gold font-serif text-3xl">{{ $vehicle->formatted_price }}</span>
                            @if($vehicle->status === 'available')
                            <span class="flex items-center gap-1.5 text-xs text-green-400 font-medium">
                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span> Available
                            </span>
                            @else
                            <span class="flex items-center gap-1.5 text-xs text-red-400 font-medium">
                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full"></span> Sold
                            </span>
                            @endif
                        </div>
                        <h1 class="font-serif text-white text-2xl mb-1">{{ $vehicle->title }}</h1>
                        <p class="text-sm text-gray-500">Stock #{{ $vehicle->stock_number }}</p>

                        <div class="mt-6 space-y-3">
                            <a href="/contact?vehicle={{ $vehicle->id }}" class="block w-full bg-gold text-dark font-semibold text-sm text-center py-3.5 rounded hover:bg-gold-light transition-colors">Inquire About This Vehicle</a>
                            <a href="tel:+19415550182" class="block w-full border border-dark-border text-white font-medium text-sm text-center py-3.5 rounded hover:border-gold transition-colors">Call (941) 555-0182</a>
                        </div>
                    </div>

                    {{-- Specifications --}}
                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <h2 class="font-serif text-white text-lg mb-4">Specifications</h2>
                        <div class="space-y-3">
                            @foreach([
                                ['label' => 'Year', 'value' => $vehicle->year],
                                ['label' => 'Make', 'value' => $vehicle->make],
                                ['label' => 'Model', 'value' => $vehicle->model . ($vehicle->trim ? ' ' . $vehicle->trim : '')],
                                ['label' => 'Mileage', 'value' => $vehicle->formatted_mileage],
                                ['label' => 'Exterior', 'value' => $vehicle->exterior_color],
                                ['label' => 'Interior', 'value' => $vehicle->interior_color],
                                ['label' => 'Engine', 'value' => $vehicle->engine],
                                ['label' => 'Transmission', 'value' => $vehicle->transmission],
                                ['label' => 'Drivetrain', 'value' => $vehicle->drivetrain],
                                ['label' => 'Fuel Type', 'value' => $vehicle->fuel_type],
                                ['label' => 'Body Style', 'value' => $vehicle->body_style],
                                ['label' => 'VIN', 'value' => $vehicle->vin],
                            ] as $spec)
                            @if($spec['value'])
                            <div class="flex justify-between items-center py-2 border-b border-dark-border last:border-0">
                                <span class="text-xs text-gray-500 uppercase tracking-wider">{{ $spec['label'] }}</span>
                                <span class="text-sm text-gray-300 {{ $spec['label'] === 'VIN' ? 'font-mono text-xs' : '' }}">{{ $spec['value'] }}</span>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- Financing Note --}}
                    <div class="bg-dark-card rounded-xl border border-dark-border p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-dark rounded-lg flex items-center justify-center border border-dark-border">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-white text-sm font-medium">Financing Available</h3>
                                <p class="text-xs text-gray-500">Competitive rates through our lending partners</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 leading-relaxed">We work with multiple lenders to find the best rate for your situation. Pre-approval available — ask us about financing options.</p>
                    </div>
                </div>
            </div>

            {{-- Related Vehicles --}}
            @if($related->count() > 0)
            <div class="mt-16">
                <h2 class="font-serif text-white text-2xl mb-8">You May Also Like</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    @foreach($related as $car)
                    <a href="{{ route('vehicle', $car) }}" class="group bg-dark-card rounded-xl border border-dark-border overflow-hidden hover:border-gold/30 transition-all duration-300">
                        <div class="aspect-[16/10] bg-dark-muted flex items-center justify-center">
                            <svg class="w-12 h-12 text-dark-border opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div class="p-5">
                            <h3 class="font-serif text-white group-hover:text-gold transition-colors mb-1">{{ $car->title }}</h3>
                            <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
                                <span>{{ $car->formatted_mileage }}</span>
                                <span class="w-1 h-1 bg-dark-muted rounded-full"></span>
                                <span>{{ $car->exterior_color }}</span>
                            </div>
                            <span class="text-gold font-serif">{{ $car->formatted_price }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

</x-layout>
