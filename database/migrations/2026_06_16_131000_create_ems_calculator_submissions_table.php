<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ems_calculator_submissions', function (Blueprint $table) {
            $table->id();

            // Submission types
            $table->boolean('is_commercial')->default(false);
            $table->string('construction_type', 100)->nullable(); // e.g. constructed, under-construction, commercial-construction

            // Location
            $table->string('city', 150)->nullable();

            // Specs
            $table->string('property_size', 100)->nullable(); // e.g. <6marla, 1800, 1-2kanal, etc.
            $table->string('package', 100)->nullable();       // basic, standard, premium (for residential <6marla)

            // Room Automation (for residential >=6marla)
            $table->json('room_counts')->nullable();           // e.g. {"bedroom": 2, "bathroom": 2, ...}

            // Additional extras (for residential >=6marla)
            $table->integer('geyser_count')->default(0);
            $table->boolean('has_water_pump')->default(false);
            $table->boolean('has_installation')->default(false);

            // Cost
            $table->decimal('estimated_cost', 14, 2);

            // Meta
            $table->string('ip_address', 50)->nullable();
            $table->string('user_agent')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ems_calculator_submissions');
    }
};
