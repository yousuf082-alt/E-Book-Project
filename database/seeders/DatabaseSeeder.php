<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Starter categories, plus sample data: 10 PDF books, 10 audio CDs (with real files)
     * and 10 dealers across Pakistan. Run the pieces on their own with:
     *   php artisan db:seed --class=SampleCatalogueSeeder
     *   php artisan db:seed --class=SampleDealerSeeder
     * Create an admin with:
     *   php artisan bookstore:admin you@example.com
     */
    public function run(): void
    {
        foreach (['Comics', 'Novels', 'Poetry', 'General Knowledge', 'Journals', 'Quiz Books', 'Story Books'] as $name) {
            Category::updateOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], ['name' => $name]);
        }

        $this->call([
            SampleCatalogueSeeder::class,
            SampleDealerSeeder::class,
        ]);
    }
}
