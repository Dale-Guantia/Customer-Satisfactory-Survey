<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Staff::create([
            'name' => 'Staff 1',
        ]);
        Staff::create([
            'name' => 'Staff 2',
        ]);
        Staff::create([
            'name' => 'Staff 3',
        ]);
        Staff::create([
            'name' => 'Staff 4',
        ]);
        Staff::create([
            'name' => 'Staff 5',
        ]);
    }
}
