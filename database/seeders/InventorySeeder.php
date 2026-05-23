<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['item_code' => 'P23.02914.SA', 'part_number' => '1', 'description' => 'SHELL ASSEMBLY', 'quantity_on_hand' => 5],
            ['item_code' => 'P23.02914.SFSS.R1', 'part_number' => '1.3', 'description' => 'SHELL FLANGE ST. SIDE', 'quantity_on_hand' => 4],
            ['item_code' => 'P23.02914.SFFS.R1', 'part_number' => '1.4', 'description' => 'SHELL FLANGE FL. SIDE', 'quantity_on_hand' => 0],
            ['item_code' => 'PTSPL1K014-R1', 'part_number' => null, 'description' => 'SHELL PIPE PLATE', 'quantity_on_hand' => 2],
            ['item_code' => 'PTSFL1A020-R0', 'part_number' => null, 'description' => 'FLANGE STD', 'quantity_on_hand' => 10],
            ['item_code' => 'P25.267.EPH', 'part_number' => null, 'description' => 'END PLATE HEADER', 'quantity_on_hand' => 8],
            ['item_code' => 'P25.267.TS', 'part_number' => null, 'description' => 'TUBE SUPPORT', 'quantity_on_hand' => 0],
            ['item_code' => 'P25.267.PG', 'part_number' => null, 'description' => 'PRESSURE GAUGE', 'quantity_on_hand' => 15],
            ['item_code' => 'P25.267.FW', 'part_number' => null, 'description' => 'FRAME WASHER', 'quantity_on_hand' => 3],
            ['item_code' => 'P25.267.CP', 'part_number' => null, 'description' => 'COVER PLATE', 'quantity_on_hand' => 1],
        ];

        foreach ($items as $item) {
            InventoryItem::updateOrCreate(
                ['item_code' => $item['item_code']],
                [
                    'part_number' => $item['part_number'],
                    'description' => $item['description'],
                    'uom' => 'NOS',
                    'specification' => 'Seeded sample stock',
                    'quantity_on_hand' => $item['quantity_on_hand'],
                    'quantity_reserved' => 0,
                ]
            );
        }
    }
}
