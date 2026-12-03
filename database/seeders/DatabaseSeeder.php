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
        // User::factory(10)->create();

        $this->call(OrganizationSeeder::class);

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@demo.com',
        ]);

        \App\Models\DocumentCategory::create(
            [
                'name' => 'SOP & Panduan',
                'slug' => 'sop-dan-panduan',
            ],
            [
                'name' => 'Perencanaan & Kinerja',
                'slug' => 'perencanaan-dan-kinerja',
            ],
            [
                'name' => 'Laporan',
                'slug' => 'laporan',
            ],
            [
                'name' => 'Regulasi',
                'slug' => 'regulasi',
            ]
        );
    }
}
