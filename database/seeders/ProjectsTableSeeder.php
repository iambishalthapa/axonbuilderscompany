<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProjectsTableSeeder extends Seeder
{
    public function run()
    {
        $projects = [
            [
                'title' => 'Central Business Tower',
                'description' => '26-floor tower with modern glass façade design.',
                'image' => 'databaseimages/projects/project1.jpg',
                'position' => 'first',
                'date' => Carbon::create(2023, 3, 15),
                'address' => 'Plot 45, Business Bay, Downtown District',
                'written_description' => 'The Central Business Tower is a 26-floor marvel showcasing modern engineering and architectural elegance. Located in the heart of the downtown district, it features a sleek glass façade, reinforced steel frame, and state-of-the-art HVAC and elevator systems. The tower was designed to meet LEED Gold standards, incorporating passive solar techniques and smart lighting. Axon’s team managed every detail—from deep piling to final glazing—ensuring a flawless finish. Its open office layout, high-speed fiber integration, and green terraces make it a premier business address. The project demonstrates Axon’s ability to deliver large-scale urban structures with precision and sustainability in mind.',
            ],
            [
                'title' => 'Skyline Residential Villas',
                'description' => 'Luxury villa community with smart automation.',
                'image' => 'databaseimages/projects/project2.jpg',
                'position' => 'second',
                'date' => Carbon::create(2022, 11, 20),
                'address' => 'Skyline Enclave, Sector 19',
                'written_description' => 'The Skyline Residential Villas project consists of 50 high-end smart homes nestled in a gated community. Each villa was designed with spacious interiors, natural light optimization, and integrated home automation. Axon utilized eco-friendly materials like recycled steel and fly ash bricks, ensuring a minimal carbon footprint. Solar panels, rainwater harvesting, and thermal insulation were standard features. Landscaped gardens, private pools, and community recreation areas round out the living experience. Axon coordinated with architects, landscapers, and sustainability consultants to create a residential zone that blends luxury with long-term environmental responsibility.',
            ],
            [
                'title' => 'Axon Industrial Complex',
                'description' => 'Heavy-duty warehouse with solar roofing.',
                'image' => 'databaseimages/projects/project3.jpg',
                'position' => 'third',
                'date' => Carbon::create(2023, 7, 5),
                'address' => 'Zone C, TechnoPark Industrial Area',
                'written_description' => 'Axon Industrial Complex is a high-load-bearing warehouse system featuring 100,000+ sq. ft. of workspace optimized for logistics and manufacturing. The facility includes thermal-coated roofing, heavy-duty flooring, and sectional roll-up doors for vehicle movement. Built using pre-engineered steel structures, the project was delivered in record time. Axon implemented dust-free painting booths, automated fire safety, and forklift-safe layouts. Strategic lighting and insulation reduce energy costs, and embedded sensors enable real-time tracking of temperature and humidity. This project stands as a benchmark in Axon’s industrial portfolio, built for both efficiency and scalability.',
            ],
            [
                'title' => 'Greenfield Eco Apartments',
                'description' => 'Sustainable apartment block with green roofs.',
                'image' => 'databaseimages/projects/project4.jpg',
                'position' => 'fourth',
                'date' => Carbon::create(2024, 1, 12),
                'address' => 'Greenfield Ave, Block 10',
                'written_description' => 'Greenfield Eco Apartments is a modern mid-rise residential complex built with sustainability at its core. Designed to maximize airflow and daylight, each unit includes energy-efficient appliances, low-E glass windows, and composting systems. Green roofs reduce the heat island effect while rooftop solar panels support energy independence. Axon incorporated smart meters, greywater recycling, and sensor-based lighting. Community gardens, EV charging stations, and bicycle lanes promote eco-friendly living. The project aligns with Axon’s vision for environmentally responsible urban housing, balancing comfort with minimal ecological impact.',
            ],
            [
                'title' => 'Metro Transit Station Build',
                'description' => 'Urban metro station with steel canopy roof.',
                'image' => 'databaseimages/projects/project5.jpg',
                'position' => 'first',
                'date' => Carbon::create(2022, 6, 10),
                'address' => 'Line 2, Urban Rail Route',
                'written_description' => 'The Metro Transit Station Build project was designed to enhance public transportation infrastructure, featuring a durable steel canopy roof to shield passengers from the elements. The station integrates accessibility features, including elevators, tactile paving, and clear signage. Axon coordinated civil works, electrical systems, and architectural finishes with stringent safety standards. The design maximizes passenger flow efficiency and reduces environmental impact by incorporating natural lighting and ventilation. This transit station stands as a key node in the city’s expanding rail network, facilitating smooth and sustainable urban mobility.',
            ],
            [
                'title' => 'TechHub Office Park',
                'description' => 'Smart office campus with energy efficiency.',
                'image' => 'databaseimages/projects/project6.jpg',
                'position' => 'second',
                'date' => Carbon::create(2023, 9, 18),
                'address' => 'Innovation Blvd, Sector 8',
                'written_description' => 'TechHub Office Park is a state-of-the-art business campus designed for innovation and collaboration. The project incorporates smart building technology to optimize lighting, HVAC, and security systems for energy efficiency and user comfort. Flexible office spaces with modular furniture cater to dynamic work styles. Axon employed sustainable building materials and integrated rainwater harvesting systems. Landscaped courtyards and pedestrian walkways create a welcoming environment for employees and visitors. This campus exemplifies Axon’s commitment to delivering future-ready commercial infrastructure.',
            ],
            [
                'title' => 'Harbor Seafront Marina',
                'description' => 'Commercial marina with steel pile foundation.',
                'image' => 'databaseimages/projects/project7.jpg',
                'position' => 'third',
                'date' => Carbon::create(2024, 4, 3),
                'address' => 'Coastal Road, Marina Bay',
                'written_description' => 'The Harbor Seafront Marina project involved the construction of a commercial marina with reinforced steel pile foundations designed to withstand tidal forces and harsh marine conditions. Axon engineered floating docks, breakwaters, and utility connections for boats of various sizes. The marina includes amenities such as fueling stations, maintenance yards, and visitor centers. Environmental safeguards such as water filtration and habitat preservation were integral during construction. This project highlights Axon’s expertise in marine infrastructure, blending functionality with coastal sustainability.',
            ],
            [
                'title' => 'Axon Smart School Campus',
                'description' => 'K-12 smart learning campus, green certified.',
                'image' => 'databaseimages/projects/project8.jpg',
                'position' => 'fourth',
                'date' => Carbon::create(2023, 2, 28),
                'address' => 'New Education Zone, Phase II',
                'written_description' => 'Axon Smart School Campus is a pioneering K-12 educational facility designed for 21st-century learning. The campus features modular classrooms, interactive technology hubs, and outdoor learning spaces. Green certifications were a priority, with energy-efficient lighting, solar power integration, and sustainable landscaping. Accessibility and safety were incorporated through wide corridors, emergency systems, and secure access control. This campus fosters an inspiring educational environment that aligns with modern pedagogical practices and environmental stewardship, showcasing Axon’s dedication to building smarter communities.',
            ],
        ];

        foreach ($projects as $project) {
            DB::table('projects')->insert([
                'project_image' => $project['image'],
                'feature_project_title' => $project['title'],
                'feature_project_description' => $project['description'],
                'written_description' => $project['written_description'],
                'card_position' => $project['position'],
                'project_date' => $project['date'],
                'address' => $project['address'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
