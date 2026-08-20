<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Update the commercial_prices table with the recommended pricing
        DB::table('commercial_prices')->where('size', '1200')->update(['price' => 90000]);
        DB::table('commercial_prices')->where('size', '1800')->update(['price' => 130000]);
        DB::table('commercial_prices')->where('size', '2200')->update(['price' => 170000]);
        DB::table('commercial_prices')->where('size', '3000')->update(['price' => 220000]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert to old pricing if needed
        DB::table('commercial_prices')->where('size', '1200')->update(['price' => 600000]);
        DB::table('commercial_prices')->where('size', '1800')->update(['price' => 900000]);
        DB::table('commercial_prices')->where('size', '2200')->update(['price' => 1100000]);
        DB::table('commercial_prices')->where('size', '3000')->update(['price' => 1500000]);
    }
};
