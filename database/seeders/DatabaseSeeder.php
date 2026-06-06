<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
        ]);

        $residents = \App\Models\Resident::factory(15)->create();
        $houses = \App\Models\House::factory(20)->create();

        // Assign residents to some houses randomly
        foreach ($houses->random(10) as $house) {
            $resident = $residents->random();
            $house->update([
                'status' => 'dihuni',
                'current_resident_id' => $resident->id,
            ]);

            \App\Models\Payment::factory(5)->create([
                'house_id' => $house->id,
                'resident_id' => $resident->id,
            ]);
        }

        \App\Models\Expense::factory(25)->create();
    }
}
