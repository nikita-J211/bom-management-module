<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::firstOrCreate(
            ['code' => 'PRJ-HEX-2800'],
            [
                'name' => 'Duplex Heat Exchanger 2800 kW',
                'description' => 'Sample manufacturing project for BOM assignment demo.',
                'urgency' => 'high',
                'default_department' => 'Production',
            ]
        );

        Project::firstOrCreate(
            ['code' => 'PRJ-OIL-COOLER'],
            [
                'name' => 'Oil Cooler Assembly',
                'description' => 'Second sample project matching BOM_REV_2.',
                'urgency' => 'normal',
                'default_department' => 'Design Team',
            ]
        );
    }
}
