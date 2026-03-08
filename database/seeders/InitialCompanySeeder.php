<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class InitialCompanySeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->firstOrCreate(
            ['code' => 'ALMOND'],
            [
                'name' => 'Almond',
                'timezone' => 'Africa/Nairobi',
                'status' => 'ACTIVE',
            ]
        );

        $company->modules()->updateOrCreate(
            ['module' => 'TRANSPORT'],
            ['is_enabled' => true]
        );

        $company->modules()->updateOrCreate(
            ['module' => 'RENTALS'],
            ['is_enabled' => true]
        );
    }
}
