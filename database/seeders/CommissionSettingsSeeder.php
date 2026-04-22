<?php

namespace Database\Seeders;

use App\Models\CommissionSetting;
use Illuminate\Database\Seeder;

class CommissionSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['role' => 'affiliate', 'percentage' => 5.00],
            ['role' => 'rm',        'percentage' => 3.00],
            ['role' => 'manager',   'percentage' => 2.00],
        ];

        foreach ($defaults as $row) {
            CommissionSetting::updateOrCreate(
                ['role' => $row['role']],
                ['percentage' => $row['percentage'], 'is_active' => true]
            );
        }
    }
}
