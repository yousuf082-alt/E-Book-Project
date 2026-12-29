<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * 10 short-summary PDFs + 10 full-story audio titles (narrated storytelling, not music).
 *
 * The files live in database/seeders/sample-assets/ and are copied to the private
 * storage disk (storage/app/editions and storage/app/audio) exactly where the
 * admin upload form would put them. The content is demo material (titles, authors
 * and audio are fictional / placeholder) — replace any of it from Admin > Books > Edit.
 *
 * Both file types are delivered only in My Library after purchase. The bundled .mp3 files
 * are short placeholder clips: upload the real narrated recordings from Admin > Books > Edit.
 *
 * Safe to run repeatedly: rows are matched by title + format.
 *   php artisan db:seed --class=SampleCatalogueSeeder
 */
class SampleCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $shelf = fn (string $name) => Category::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        )->id;

        $assets = database_path('seeders/sample-assets');

        // ---------------------------------------------------------------- PDF books
        // [file slug, title, author, price, year, shelf, short-summary description]
        $pdfs = [
            ['lahore-ki-galiyan', 'Lahore Ki Galiyan', 'Ayesha Rana', 4.50, 2021, 'General Knowledge', 'Short summary PDF: a walk through the lanes, bakeries and bookstalls of the old walled city of Lahore.'],
            ['indus-diaries', 'The Indus Diaries', 'Faisal Mehmood', 5.00, 2020, 'Journals', 'Short summary PDF: travel journal entries along the Indus, from the mountains of Skardu down to the delta.'],
            ['karakoram-nights', 'Karakoram Nights', 'Sana Iqbal', 3.50, 2022, 'Story Books', 'Short summary PDF: short stories set in the high villages of Hunza and Shigar, told by firelight.'],
            ['chai-aur-kitab', 'Chai Aur Kitab', 'Bilal Ahmed', 2.50, 2019, 'Novels', 'Short summary PDF: a gentle novel about a Karachi bookseller, his regulars and endless cups of tea.'],
            ['sindh-ke-rang', 'Sindh Ke Rang', 'Maryam Soomro', 4.00, 2023, 'General Knowledge', 'Short summary PDF: a colourful tour of Sindhi crafts: ajrak, rilli and hand-painted pottery.'],
            ['quetta-ka-mausam', 'Quetta Ka Mausam', 'Hamza Baloch', 3.00, 2018, 'Poetry', 'Short summary PDF: poems about orchards, snow and the changing seasons of the Bolan hills.'],
            ['peshawar-qissa', 'Qissa Khwani Tales', 'Noor Khan', 3.50, 2021, 'Story Books', 'Short summary PDF: retold bazaar stories from the storytellers\' street of Peshawar.'],
            ['quiz-pakistan', 'Pakistan Quiz Challenge', 'Usman Tariq', 2.00, 2024, 'Quiz Books', 'Short summary PDF: 500 general knowledge questions on Pakistan\'s history, geography and culture.'],
            ['nanha-tara', 'Nanha Tara', 'Hina Shaikh', 2.50, 2022, 'Story Books', 'Short summary PDF: bedtime stories for young readers, with gentle morals and friendly animals.'],
            ['comic-mohalla', 'Mohalla Heroes (Comic)', 'Danish Qureshi', 3.00, 2023, 'Comics', 'Short summary PDF: a comic about neighbourhood kids who solve mysteries on their street.'],
        ];

        foreach ($pdfs as [$slug, $title, $author, $price, $year, $shelfName, $desc]) {
            $source = "{$assets}/pdf/{$slug}.pdf";
            $stored = Storage::putFileAs('editions', new File($source), "sample-{$slug}.pdf");

            Book::updateOrCreate(
                ['title' => $title, 'format' => 'pdf'],
                [
                    'author' => $author,
                    'price' => $price,
                    'year' => $year,
                    'stock' => null, // digital: unlimited
                    'category_id' => $shelf($shelfName),
                    'description' => $desc,
                    'pdf_path' => $stored,
                    'pdf_name' => "{$slug}.pdf",
                    'pdf_size' => filesize($source),
                ]
            );
        }

        // ---------------------------------------------------------------- full-story audio
        // Narrated storytelling (audiobook style): a narrator reads the whole story, no music tracks.
        // [source file slug, title, narrator, price, year, shelf, stock, description]
        $cds = [
            ['sufi-kalam-sampler', 'The Weaver of Multan', 'Narrated by Imran Sheikh', 9.00, 2022, 'Audio Stories', 25, 'Full-story audio: a narrated tale of a Multani weaver, a stolen loom and the neighbours who helped him get it back.'],
            ['lok-geet-punjab', 'Tales from the Punjab Harvest', 'Narrated by Sartaj Virk', 8.00, 2021, 'Audio Stories', 30, 'Full-story audio: village tales of harvest time, wedding mix-ups and a mischievous mela fair, read aloud in a warm storyteller\'s voice.'],
            ['sindhi-sama', 'Evenings on the Indus', 'Narrated by Mehrunnisa Memon', 9.50, 2020, 'Audio Stories', 18, 'Full-story audio: a slow, unhurried narrated story of a ferryman, his river and the passengers who change his life.'],
            ['pashto-rubab', 'The Hujra Storyteller', 'Narrated by Gul Rahman', 8.50, 2019, 'Audio Stories', 20, 'Full-story audio: a Pashtun elder narrates three tales told around the hujra fire, each with a twist at the end.'],
            ['balochi-suroz', 'The Camel Girl of Makran', 'Narrated by Zeenat Baloch', 9.00, 2023, 'Audio Stories', 15, 'Full-story audio: a coastal and desert adventure of a girl who guides a lost caravan home, narrated start to finish.'],
            ['urdu-ghazal-night', 'A Night in Old Delhi', 'Narrated by Zarina Ali', 10.00, 2022, 'Audio Stories', 22, 'Full-story audio: a narrated short story of a bookseller, a missing letter and one long evening in the old city.'],
            ['kids-nursery-urdu', 'Bedtime Stories in Urdu', 'Narrated by Aunty Saima', 6.50, 2024, 'Story Books', 40, 'Full-story audio: five gentle bedtime stories for children, read aloud with friendly animals and soft morals.'],
            ['quran-tilawat-calm', 'The Honest Woodcutter', 'Narrated by Ahmed Siddiqui', 7.00, 2021, 'Story Books', 28, 'Full-story audio: a classic moral tale of honesty and a woodcutter\'s luck, told in a calm narrator\'s voice.'],
            ['mountain-folk-gilgit', 'Legends of Gilgit-Baltistan', 'Narrated by Karim Hunzai', 8.00, 2023, 'Audio Stories', 16, 'Full-story audio: mountain legends of snow leopards, hidden valleys and brave shepherds, narrated in full.'],
            ['classical-raag-morning', 'The Morning Train to Peshawar', 'Narrated by Rehan Khan', 11.00, 2018, 'Audio Stories', 12, 'Full-story audio: a novella-length narrated story of strangers sharing one train compartment, one morning.'],
        ];

        foreach ($cds as [$slug, $title, $narrator, $price, $year, $shelfName, $stock, $desc]) {
            $source = "{$assets}/audio/{$slug}.mp3";
            $stored = Storage::putFileAs('audio', new File($source), "sample-{$slug}.mp3");

            // Matched on the stored file, so re-seeding turns the old music CDs into
            // storytelling titles in place (same ids, so existing orders stay linked).
            Book::updateOrCreate(
                ['audio_path' => $stored, 'format' => 'cd'],
                [
                    'title' => $title,
                    'author' => $narrator,
                    'price' => $price,
                    'year' => $year,
                    'stock' => null, // digital audio: unlimited
                    'category_id' => $shelf($shelfName),
                    'description' => $desc,
                    'audio_name' => Str::slug($title).'-full-story.mp3',
                    'audio_mime' => 'audio/mpeg',
                    'audio_size' => filesize($source),
                ]
            );
        }

        // The old music shelf is no longer used by any title.
        Category::where('slug', 'music-audio')->whereDoesntHave('books')->delete();
    }
}
