<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            [
                'year' => 2024, 'make' => 'Porsche', 'model' => '911 Carrera', 'trim' => 'S',
                'price' => 134900, 'mileage' => 3200,
                'exterior_color' => 'GT Silver Metallic', 'interior_color' => 'Black Leather',
                'transmission' => 'PDK 8-Speed', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'RWD', 'engine' => '3.0L Twin-Turbo Flat-6',
                'body_style' => 'Coupe', 'vin' => 'WP0AB2A95RS123456', 'stock_number' => 'MV-001',
                'description' => 'Stunning 911 Carrera S in GT Silver Metallic with full Sport Chrono Package. One owner, dealer maintained with complete service history. Features include Sport Exhaust, PASM suspension, and the premium Bose sound system.',
                'features' => ['Sport Chrono Package', 'PASM Sport Suspension', 'Sport Exhaust', 'Bose Surround Sound', 'LED Matrix Headlights', 'Heated Seats', 'Apple CarPlay', 'Rear Camera', 'Park Assist', 'Lane Change Assist'],
                'status' => 'available', 'is_featured' => true, 'sort_order' => 1,
            ],
            [
                'year' => 2023, 'make' => 'Mercedes-Benz', 'model' => 'G-Class', 'trim' => 'G 550',
                'price' => 178500, 'mileage' => 8400,
                'exterior_color' => 'Obsidian Black', 'interior_color' => 'Macchiato Beige Nappa',
                'transmission' => '9G-TRONIC', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'AWD', 'engine' => '4.0L V8 Biturbo',
                'body_style' => 'SUV', 'vin' => 'WDCYC3KF9PX234567', 'stock_number' => 'MV-002',
                'description' => 'Iconic G-Class in Obsidian Black with the luxurious Macchiato Beige interior. This is the definitive luxury SUV — commanding presence meets uncompromising comfort. AMG Line exterior, designo leather, and every available technology package.',
                'features' => ['AMG Line Exterior', 'designo Leather', 'Burmester 3D Sound', 'Active Multicontour Seats', 'Head-Up Display', 'Night Vision Assist', '360° Camera', 'Heated & Ventilated Seats', 'Wireless Charging', 'MBUX Navigation'],
                'status' => 'available', 'is_featured' => true, 'sort_order' => 2,
            ],
            [
                'year' => 2024, 'make' => 'BMW', 'model' => 'M4', 'trim' => 'Competition xDrive',
                'price' => 89700, 'mileage' => 1800,
                'exterior_color' => 'Isle of Man Green', 'interior_color' => 'Yas Marina Blue / Black Merino',
                'transmission' => '8-Speed M Steptronic', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'AWD', 'engine' => '3.0L Twin-Turbo I6',
                'body_style' => 'Coupe', 'vin' => 'WBS43AZ09RCH45678', 'stock_number' => 'MV-003',
                'description' => 'Nearly new M4 Competition xDrive in the exclusive Isle of Man Green with the striking blue and black interior combination. Carbon fiber roof, M Carbon bucket seats, and the full M Driver\'s Package. A true driver\'s car with all-weather capability.',
                'features' => ['M Carbon Bucket Seats', 'Carbon Fiber Roof', 'M Driver\'s Package', 'Harman Kardon Audio', 'M Carbon Exterior', 'Adaptive LED Headlights', 'M Sport Differential', 'Parking Assistant Plus', 'Driving Assistant Pro', 'M Compound Brakes'],
                'status' => 'available', 'is_featured' => true, 'sort_order' => 3,
            ],
            [
                'year' => 2023, 'make' => 'Audi', 'model' => 'RS 7', 'trim' => 'Sportback',
                'price' => 124900, 'mileage' => 11200,
                'exterior_color' => 'Nardo Grey', 'interior_color' => 'Black Valcona Leather',
                'transmission' => '8-Speed Tiptronic', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'quattro AWD', 'engine' => '4.0L TFSI V8',
                'body_style' => 'Sedan', 'vin' => 'WUAWAAFC5PN567890', 'stock_number' => 'MV-004',
                'description' => 'The RS 7 in the iconic Nardo Grey — arguably the best color for this silhouette. Dynamic Plus package with ceramic brakes, sport exhaust, and the RS Sport Suspension Plus with Dynamic Ride Control. A four-door supercar in disguise.',
                'features' => ['Dynamic Plus Package', 'Carbon Ceramic Brakes', 'RS Sport Exhaust', 'Bang & Olufsen 3D', 'Night Vision', 'Matrix LED Headlights', 'Sport Suspension Plus', 'Head-Up Display', 'Massage Seats', 'Carbon Inlays'],
                'status' => 'available', 'is_featured' => false, 'sort_order' => 4,
            ],
            [
                'year' => 2024, 'make' => 'Range Rover', 'model' => 'Sport', 'trim' => 'First Edition',
                'price' => 112000, 'mileage' => 5600,
                'exterior_color' => 'Batumi Gold', 'interior_color' => 'Caraway / Ebony',
                'transmission' => '8-Speed Automatic', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'AWD', 'engine' => '4.4L Twin-Turbo V8',
                'body_style' => 'SUV', 'vin' => 'SALWG2RK5RA678901', 'stock_number' => 'MV-005',
                'description' => 'Range Rover Sport First Edition in the stunning Batumi Gold. This is the pinnacle of sporting luxury — effortlessly elegant with serious performance. Meridian Signature sound, pixel LED headlights, and the full Terrain Response 2 system.',
                'features' => ['First Edition Spec', 'Meridian Signature Sound', 'Pixel LED Headlights', 'Terrain Response 2', 'Air Suspension', 'ClearSight Mirror', 'Heated Steering Wheel', 'Adaptive Cruise', '360° Surround Camera', 'Cabin Air Purification'],
                'status' => 'available', 'is_featured' => false, 'sort_order' => 5,
            ],
            [
                'year' => 2023, 'make' => 'Lamborghini', 'model' => 'Huracán', 'trim' => 'Tecnica',
                'price' => 274900, 'mileage' => 2100,
                'exterior_color' => 'Grigio Titans', 'interior_color' => 'Nero Ade / Arancio Leonis',
                'transmission' => '7-Speed LDF', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'RWD', 'engine' => '5.2L V10',
                'body_style' => 'Coupe', 'vin' => 'ZHWUF4ZF7PLA789012', 'stock_number' => 'MV-006',
                'description' => 'The Huracán Tecnica bridges the gap between the EVO and the STO — rear-wheel drive purity with enhanced aerodynamics. Grigio Titans exterior with Arancio Leonis accents creates a striking, purposeful presence. Naturally aspirated V10 perfection.',
                'features' => ['Rear-Wheel Steering', 'Magneto-Rheological Suspension', 'Carbon Ceramic Brakes', 'LDVI Vehicle Dynamics', 'Lamborghini Telemetry', 'Lifting System', 'Apple CarPlay', 'Digital Cockpit', 'Sport Exhaust', 'Forged Wheels'],
                'status' => 'available', 'is_featured' => false, 'sort_order' => 6,
            ],
            [
                'year' => 2024, 'make' => 'Tesla', 'model' => 'Model S', 'trim' => 'Plaid',
                'price' => 94500, 'mileage' => 4800,
                'exterior_color' => 'Ultra White', 'interior_color' => 'Cream',
                'transmission' => 'Single-Speed', 'fuel_type' => 'Electric',
                'drivetrain' => 'AWD', 'engine' => 'Tri Motor Electric',
                'body_style' => 'Sedan', 'vin' => '5YJSA1E69RF890123', 'stock_number' => 'MV-007',
                'description' => 'Model S Plaid in Ultra White with the premium cream interior. 1,020 horsepower, 0-60 in under 2 seconds, and 396 miles of range. Full Self-Driving capability included. This is the benchmark for electric performance sedans.',
                'features' => ['Full Self-Driving', '1,020 HP Tri Motor', 'Yoke Steering', '17" Cinematic Display', 'Premium Audio (22 speakers)', 'Glass Roof', 'Ventilated Seats', 'HEPA Air Filter', 'Sentry Mode', 'Wireless Phone Charging'],
                'status' => 'available', 'is_featured' => false, 'sort_order' => 7,
            ],
            [
                'year' => 2023, 'make' => 'Ferrari', 'model' => 'Roma', 'trim' => null,
                'price' => 249900, 'mileage' => 6200,
                'exterior_color' => 'Blu Pozzi', 'interior_color' => 'Cuoio Heritage',
                'transmission' => '8-Speed F1 DCT', 'fuel_type' => 'Gasoline',
                'drivetrain' => 'RWD', 'engine' => '3.9L Twin-Turbo V8',
                'body_style' => 'Coupe', 'vin' => 'ZFF62LHA7P0234567', 'stock_number' => 'MV-008',
                'description' => 'Ferrari Roma in the rare Blu Pozzi over Cuoio Heritage leather — a color combination that evokes the grand touring Ferraris of the 1960s. This is the La Nuova Dolce Vita distilled into automotive form. Elegant, refined, and devastatingly fast.',
                'features' => ['Carbon Fiber Driving Zone', 'JBL Professional Audio', 'Adaptive Headlights', 'AFS System', 'Dual-Cockpit Architecture', 'Racing Manettino', 'Parking Camera', 'Front & Rear Sensors', 'Apple CarPlay', 'Carbon Fiber Steering Wheel'],
                'status' => 'sold', 'is_featured' => false, 'sort_order' => 8,
            ],
        ];

        foreach ($vehicles as $v) {
            $v['title'] = $v['year'] . ' ' . $v['make'] . ' ' . $v['model'] . ($v['trim'] ? ' ' . $v['trim'] : '');
            $v['slug'] = Str::slug($v['title']);
            Vehicle::create($v);
        }
    }
}
