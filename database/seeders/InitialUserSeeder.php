<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;

class InitialUserSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->where('code', 'ALMOND')->firstOrFail();

        $users = [
            [
                'name' => 'super_test',
                'email' => 'super_test@almond.local',
                'password' => 'super_pass',
                'role' => 'super_admin',
            ],
            [
                'name' => 'admin_test',
                'email' => 'admin_test@almond.local',
                'password' => 'admin_pass',
                'role' => 'admin',
            ],
        ];

        foreach ($users as $seedUser) {
            $user = User::query()->updateOrCreate(
                ['email' => $seedUser['email']],
                [
                    'company_id' => $company->id,
                    'name' => $seedUser['name'],
                    'password' => $seedUser['password'],
                    'email_verified_at' => Carbon::now(),
                ]
            );

            $user->syncRoles([$seedUser['role']]);
        }
    }
}
