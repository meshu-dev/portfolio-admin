<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class LocalSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TypeSeeder::class,
        ]);

        $params = ['users' => User::all()];

        $this->call(LinkSeeder::class, parameters: $params);
        $this->call(TechnologySeeder::class, parameters: $params);
        $this->call(CvSeeder::class, parameters: $params);
        $this->call(PortfolioSeeder::class, parameters: $params);
    }
}
