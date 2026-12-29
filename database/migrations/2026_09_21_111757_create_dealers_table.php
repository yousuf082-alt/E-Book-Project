<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dealers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('region');
            $table->string('address');
            $table->string('phone');  
            $table->string('tel');    
            $table->string('hours');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        $now = now();
        $rows = [
            ['Thorn & Ledger Books', 'Old Town', '14 Weavers Lane, Old Town', '+1 (555) 014-2288', '15550142288', 'Mon–Sat 10:00–18:00', 'Fine bindings, local history, and a resident cat.'],
            ['The E-books Annex', 'Old Town', '2 Printers Court, Old Town', '+1 (555) 014-0007', '15550140007', 'Tue–Sun 11:00–19:00', 'Our flagship counter: signed editions and same-day digital unlocks.'],
            ['Second Shelf', 'Riverside', '88 Mill Race Road, Riverside', '+1 (555) 042-5510', '15550425510', 'Daily 09:00–21:00', 'Second-hand fiction at honest prices; trade-ins on Sundays.'],
            ['Lantern Street Books', 'Riverside', '3 Lantern Street, Riverside', '+1 (555) 042-9017', '15550429017', 'Daily 10:00–22:00', 'Open late. Poetry on the ground floor, coffee and argument in the basement.'],
            ['The Paper Anchor', 'Harbor Quarter', '6 Quay Street, Harbor Quarter', '+1 (555) 063-7742', '15550637742', 'Mon–Fri 08:00–17:00', 'Charts, logbooks, and sea-stained paperbacks of every kind.'],
            ['Quill & Vane', 'University Hill', '31 College Steps, University Hill', '+1 (555) 091-3356', '15550913356', 'Mon–Sat 10:00–20:00', 'Academic remainders, course sets, and a letterpress studio upstairs.'],
            ['Fieldnotes & Folios', 'North Market', 'Stalls 12–14, North Market Hall', '+1 (555) 027-8801', '15550278801', 'Thu–Sun 07:00–14:00', 'Maps, almanacs, and stationery for people who write outdoors.'],
            ['The Bindery', 'West Ridge', '45 Cooper Lane, West Ridge', '+1 (555) 038-4460', '15550384460', 'By appointment', 'Repairs and rebinds; will fetch any title on this list within a week.'],
        ];

        DB::table('dealers')->insert(array_map(fn ($r) => [
            'name' => $r[0], 'region' => $r[1], 'address' => $r[2], 'phone' => $r[3],
            'tel' => $r[4], 'hours' => $r[5], 'note' => $r[6],
            'created_at' => $now, 'updated_at' => $now,
        ], $rows));
    }

    public function down(): void
    {
        Schema::dropIfExists('dealers');
    }
};