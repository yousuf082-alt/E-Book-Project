<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_id', 32)->nullable()->unique()->after('order_no');
        });

        // Give every existing order a tracking ID too.
        DB::table('orders')->whereNull('tracking_id')->orderBy('id')->each(function ($order) {
            do {
                $id = 'TRK-'.date('ymd', strtotime($order->created_at ?? 'now')).'-'.strtoupper(Str::random(8));
            } while (DB::table('orders')->where('tracking_id', $id)->exists());

            DB::table('orders')->where('id', $order->id)->update(['tracking_id' => $id]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('tracking_id');
        });
    }
};
