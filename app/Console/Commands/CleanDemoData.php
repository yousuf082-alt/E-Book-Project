<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\Category;
use App\Models\Dealer;
use App\Models\User;
use Illuminate\Console\Command;

class CleanDemoData extends Command
{
    protected $signature = 'bookstore:clean-demo {--users : Also delete the old demo accounts (@marginalia.test)}';

    protected $description = 'Remove the sample books, dealers and demo accounts that shipped with the first version';

    public function handle(): int
    {
        $titles = [
            'The Salt Marsh Diaries', 'Cartography of Small Rooms', 'A Field Guide to Vanishing Lanterns',
            'The Bell Foundry', 'Notes on Falling Rain', 'The Iron Orchard', 'Seventeen Ways of Looking at a Harbor',
            "Marginalia: A Reader's Companion", 'Winter Almanac', 'The Night Navigator',
        ];

        $books = Book::whereIn('title', $titles)->delete();
        $dealers = Dealer::query()->delete();
        Category::whereIn('slug', ['essays', 'novels', 'poetry', 'field-guides', 'audio', 'reference'])->update(['description' => null]);

        $this->info("Removed {$books} sample books and {$dealers} sample dealers.");

        if ($this->option('users')) {
            if ($this->confirm('Delete customer@marginalia.test and admin@marginalia.test (and their orders)? Create your own admin first with bookstore:admin.')) {
                $n = User::whereIn('email', ['customer@marginalia.test', 'admin@marginalia.test'])->delete();
                $this->info("Removed {$n} demo accounts.");
            }
        }

        return self::SUCCESS;
    }
}
