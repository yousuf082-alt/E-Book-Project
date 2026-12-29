<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private array $shelves = ['Comics', 'Novels', 'Poetry', 'General Knowledge', 'Journals', 'Quiz Books', 'Story Books'];

    /** Make sure the catalogue shelves exist (safe to run on a database that already has some). */
    public function up(): void
    {
        foreach ($this->shelves as $name) {
            $slug = Str::slug($name);
            if (! DB::table('categories')->where('slug', $slug)->exists()) {
                DB::table('categories')->insert(['name' => $name, 'slug' => $slug, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    /** Nothing to undo: shelves may already hold books. */
    public function down(): void
    {
    }
};
