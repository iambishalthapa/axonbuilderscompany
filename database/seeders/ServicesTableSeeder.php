<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('services')->insert([
            [
                'services_image' => 'databaseimages/services/1752598013_o9HY7xHrE3.jpg',
                'services_title' => 'Design',
                'short_description' => 'Creative design services to elevate your brand.',
                'written_description' => 'Our design service combines innovation and functionality to deliver visually appealing and user-centric designs. We focus on every aspect from layout, color theory, typography, and brand identity to ensure consistency and impact. Our team of experts translates your ideas into compelling visuals, enhancing user experience and engagement across digital and print mediums. Trust us to bring your vision to life with precision and creativity.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'services_image' => 'databaseimages/services/commerical.jpg',
                'services_title' => 'Construction',
                'short_description' => 'Reliable construction with expert planning team.',
                'written_description' => 'We provide professional construction services tailored to your needs. From residential to commercial projects, our skilled team manages every phase with safety, efficiency, and top-quality workmanship. We adhere to strict timelines, budgets, and standards to deliver exceptional outcomes. Using the latest technologies and sustainable practices, we ensure every structure we build stands strong and serves its purpose for years to come.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'services_image' => 'databaseimages/services/supervision.jpeg',
                'services_title' => 'Supervision',
                'short_description' => 'Comprehensive project supervision services.',
                'written_description' => 'Our supervision service ensures that your construction projects meet all regulatory and quality standards. We monitor daily progress, coordinate between stakeholders, enforce safety protocols, and ensure material and workmanship compliance. With expert oversight and detailed reporting, we reduce risks and enhance project efficiency. Whether small or large-scale, our team ensures your investment delivers the desired results with peace of mind.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'services_image' => 'databaseimages/services/valuation.jpg',
                'services_title' => 'Valuation',
                'short_description' => 'Trusted valuation for properties and assets.',
                'written_description' => 'Our valuation services provide accurate, data-driven assessments of your property or asset’s worth. We follow international standards and local regulations to deliver trusted reports used for financing, investment, taxation, and insurance purposes. Our team uses modern tools and deep market analysis to determine fair market values. Whether for real estate, machinery, or businesses, we help you make confident financial decisions.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'services_image' => 'databaseimages/services/waterproof.jpg',
                'services_title' => 'Waterproof',
                'short_description' => 'Advanced waterproofing for strong protection.',
                'written_description' => 'We offer specialized waterproofing solutions to protect structures from moisture and water damage. Our services include surface treatments, coatings, membranes, and drainage systems. With thorough inspections and proven techniques, we ensure durability and prevent issues like mold, corrosion, and seepage. Whether basements, rooftops, or walls—our waterproofing guarantees longevity and safety for your building.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'services_image' => 'databaseimages/services/commerical.jpg',
                'services_title' => 'Gharnaaska',
                'short_description' => 'Expert gharnaaska service, quality assured.',
                'written_description' => 'Our gharnaaska service delivers unmatched craftsmanship for your specialized needs. Whether it’s architectural details, customized structures, or traditional touches, we handle it with precision. We combine cultural aesthetics with modern engineering to produce unique and durable outcomes. Our team ensures each project reflects both heritage and functionality, delivering a finished product you’ll be proud of.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
