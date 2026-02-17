<x-layout title="About">

    {{-- Hero --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-4">Our Story</p>
                <h1 class="text-4xl md:text-5xl font-serif text-white mb-6 leading-tight">Not a Dealership.<br><span class="text-gold italic">A Collection.</span></h1>
                <p class="text-gray-400 text-lg leading-relaxed">MotorVault was founded on a simple principle: exceptional cars deserve exceptional care. We're not interested in volume — we're interested in finding the right vehicle for the right person.</p>
            </div>
        </div>
    </section>

    {{-- Story --}}
    <section class="py-16 bg-dark-card border-y border-dark-border">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-3xl font-serif text-white mb-6">Built on Passion,<br>Driven by Standards</h2>
                    <div class="space-y-4 text-gray-400 text-sm leading-relaxed">
                        <p>Every vehicle that enters the MotorVault collection goes through a rigorous selection process. We inspect history, verify provenance, assess mechanical condition, and evaluate overall character. Most cars we review don't make the cut.</p>
                        <p>Our Sarasota showroom is designed to feel more like a private gallery than a dealership floor. Vehicles are presented in their best light, with detailed documentation available for every car. We believe the buying experience should match the quality of the cars we sell.</p>
                        <p>Whether you're adding to a collection, finding a weekend driver, or purchasing your dream car, we provide the same level of attention and transparency. Private viewings, enclosed transport, and financing coordination are all part of the MotorVault experience.</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        @foreach([
                            ['number' => '150+', 'label' => 'Vehicles Curated'],
                            ['number' => '98%', 'label' => 'Client Satisfaction'],
                            ['number' => '12', 'label' => 'Years of Experience'],
                            ['number' => '40+', 'label' => 'Marques Represented'],
                        ] as $stat)
                        <div class="bg-dark rounded-xl border border-dark-border p-6 text-center">
                            <p class="text-2xl font-serif text-gold mb-1">{{ $stat['number'] }}</p>
                            <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-gold text-xs font-medium tracking-[0.2em] uppercase mb-3">Our Values</p>
                <h2 class="text-3xl font-serif text-white">What Guides Us</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Integrity First', 'desc' => 'Every vehicle comes with complete disclosure. We document everything — from minor cosmetic wear to full service history. Trust is earned through transparency, not promises.'],
                    ['title' => 'Quality Over Quantity', 'desc' => 'We maintain a deliberately small inventory. This allows us to know every vehicle intimately and match cars to buyers with confidence. Less is genuinely more.'],
                    ['title' => 'Relationships Matter', 'desc' => 'Many of our clients have purchased multiple vehicles through us. We prioritize long-term relationships over single transactions, and our reputation reflects that commitment.'],
                ] as $value)
                <div class="bg-dark-card rounded-xl border border-dark-border p-8">
                    <div class="w-1 h-8 bg-gold rounded mb-6"></div>
                    <h3 class="font-serif text-white text-lg mb-3">{{ $value['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $value['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 bg-dark-card border-t border-dark-border">
        <div class="max-w-3xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-serif text-white mb-4">Visit Our Showroom</h2>
            <p class="text-gray-500 text-sm mb-8">1847 Tamiami Trail, Sarasota, FL 34236. Private viewings available by appointment.</p>
            <a href="/contact" class="bg-gold text-dark font-semibold px-8 py-4 rounded hover:bg-gold-light transition-colors text-sm inline-block">Schedule a Visit</a>
        </div>
    </section>

</x-layout>
