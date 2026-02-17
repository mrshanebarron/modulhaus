<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Projects — Polish container/modular housing manufacturer
        $projects = [
            [
                'title' => 'Wrocław Community Center',
                'slug' => 'wroclaw-community-center',
                'description' => 'A 320 m² modular community center built from 8 social containers, featuring a multipurpose hall, kitchen facilities, and accessible restrooms. Delivered and assembled in just 12 days for the Wrocław municipal government. The building serves as a neighborhood gathering space and emergency shelter.',
                'location' => 'Wrocław, Poland',
                'category' => 'social',
                'modules_used' => 8,
                'area_sqm' => 320,
                'build_days' => 12,
                'is_featured' => true,
                'year' => 2025,
                'sort_order' => 1,
            ],
            [
                'title' => 'Kraków Family Residence',
                'slug' => 'krakow-family-residence',
                'description' => 'A modern 3-bedroom family home composed of 6 residential modules with an open-plan living area, full kitchen, and private garden terrace. Energy-efficient design with triple-glazed windows and 15 cm mineral wool insulation achieving an energy rating of A+.',
                'location' => 'Kraków, Poland',
                'category' => 'residential',
                'modules_used' => 6,
                'area_sqm' => 185,
                'build_days' => 18,
                'is_featured' => true,
                'year' => 2025,
                'sort_order' => 2,
            ],
            [
                'title' => 'Gdańsk Worker Housing Complex',
                'slug' => 'gdansk-worker-housing',
                'description' => 'A 24-unit worker housing complex for the Gdańsk shipyard expansion, providing comfortable temporary accommodation with shared kitchen and laundry facilities. Each unit includes climate control, private bathroom, and high-speed internet connectivity.',
                'location' => 'Gdańsk, Poland',
                'category' => 'social',
                'modules_used' => 32,
                'area_sqm' => 960,
                'build_days' => 28,
                'is_featured' => false,
                'year' => 2024,
                'sort_order' => 3,
            ],
            [
                'title' => 'Poznań Modular Villa',
                'slug' => 'poznan-modular-villa',
                'description' => 'An architect-designed luxury villa using 10 premium residential modules with floor-to-ceiling glazing, smart home integration, and a green roof system. The project demonstrates that modular construction delivers the same quality as traditional building methods.',
                'location' => 'Poznań, Poland',
                'category' => 'residential',
                'modules_used' => 10,
                'area_sqm' => 280,
                'build_days' => 22,
                'is_featured' => true,
                'year' => 2025,
                'sort_order' => 4,
            ],
            [
                'title' => 'Łódź Emergency Medical Station',
                'slug' => 'lodz-medical-station',
                'description' => 'A rapidly deployable medical station built from 4 specialized containers with examination rooms, a pharmacy storage area, and waiting room. Designed for emergency deployment with full medical-grade ventilation and water purification systems.',
                'location' => 'Łódź, Poland',
                'category' => 'social',
                'modules_used' => 4,
                'area_sqm' => 120,
                'build_days' => 8,
                'is_featured' => false,
                'year' => 2024,
                'sort_order' => 5,
            ],
            [
                'title' => 'Katowice Startup Office Hub',
                'slug' => 'katowice-startup-hub',
                'description' => 'A two-story commercial office space from 12 modules, housing 6 startup offices, a coworking area, meeting rooms, and a rooftop terrace. Industrial-chic design with exposed steel framing, polished concrete floors, and full fiber-optic connectivity.',
                'location' => 'Katowice, Poland',
                'category' => 'commercial',
                'modules_used' => 12,
                'area_sqm' => 420,
                'build_days' => 20,
                'is_featured' => false,
                'year' => 2024,
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
