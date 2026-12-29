<?php

namespace Database\Seeders;

use App\Models\Dealer;
use Illuminate\Database\Seeder;

/**
 * 10 sample local dealers, one in each of 10 Pakistani cities.
 * Shop names are fictional and the phone numbers use a reserved-looking
 * "555" exchange so nobody real gets called. "region" holds the city,
 * which is what the dealer directory filters on.
 *
 *   php artisan db:seed --class=SampleDealerSeeder
 */
class SampleDealerSeeder extends Seeder
{
    public function run(): void
    {
        // [name, city, address, phone, hours, note]  (tel: digits are derived from the phone)
        $dealers = [
            ['Karachi Kitab Ghar', 'Karachi', 'Shop 12, Urdu Bazaar, Saddar, Karachi', '+92 21 3555 0101', 'Mon–Sat 10:00–20:00', 'Wide range of Urdu and English books; audio CD listening corner.'],
            ['Lahore Book Mart', 'Lahore', '45 Urdu Bazaar, Anarkali, Lahore', '+92 42 3555 0102', 'Daily 10:00–21:00', 'Old-city favourite for novels, poetry and classic CDs.'],
            ['Islamabad Reader\'s Corner', 'Islamabad', 'Shop 7, Jinnah Super Market, F-7, Islamabad', '+92 51 2555 0103', 'Mon–Sat 11:00–21:00', 'Quiet reading cafe with PDF-unlock help at the counter.'],
            ['Pindi Kitab Centre', 'Rawalpindi', '22 Raja Bazaar Road, Rawalpindi', '+92 51 5555 0104', 'Mon–Sat 09:30–19:30', 'Textbooks, quiz books and school supplies.'],
            ['Qissa Khwani Books', 'Peshawar', '9 Qissa Khwani Bazaar, Peshawar', '+92 91 2555 0105', 'Sat–Thu 09:00–19:00', 'Pashto and Urdu titles with a rubab and folk music CD section.'],
            ['Quetta Library Point', 'Quetta', 'Shop 3, Jinnah Road, Quetta', '+92 81 2555 0106', 'Mon–Sat 10:00–18:00', 'Balochi, Brahui and Urdu literature; special orders welcome.'],
            ['Multan Kitab Khana', 'Multan', '18 Hussain Agahi Bazaar, Multan', '+92 61 4555 0107', 'Mon–Sat 10:00–20:00', 'Sufi poetry, kalam CDs and illustrated story books.'],
            ['Faisalabad Book Hub', 'Faisalabad', '31 Clock Tower Road, Faisalabad', '+92 41 2555 0108', 'Mon–Sat 10:00–21:00', 'Comics, children\'s books and quick CD pickup.'],
            ['Hyderabad Sindhi Adabi Store', 'Hyderabad', 'Shop 5, Resham Gali, Hyderabad, Sindh', '+92 22 2555 0109', 'Mon–Sat 10:00–19:00', 'Sindhi literature, sama and folk music CDs.'],
            ['Sialkot Knowledge House', 'Sialkot', '14 Paris Road, Sialkot', '+92 52 4555 0110', 'Mon–Sat 10:00–20:00', 'General knowledge, journals and exam preparation guides.'],
        ];

        foreach ($dealers as [$name, $city, $address, $phone, $hours, $note]) {
            $tel = preg_replace('/\D+/', '', $phone); // digits only, used for tel: links
            Dealer::updateOrCreate(
                ['name' => $name],
                ['region' => $city, 'address' => $address, 'phone' => $phone, 'tel' => $tel, 'hours' => $hours, 'note' => $note]
            );
        }
    }
}
