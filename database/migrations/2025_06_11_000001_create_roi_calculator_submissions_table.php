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
        Schema::create('roi_calculator_submissions', function (Blueprint $table) {
            $table->id();

            // Identity (all optional since wizard doesn't require login)
            $table->string('name', 150)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('phone', 50)->nullable();

            // Step 1 — Transport
            $table->json('transport')->nullable();           // array: ['car','bike',...]
            $table->json('fuel_types')->nullable();          // array: ['petrol','cng',...]
            $table->decimal('daily_km', 6, 1)->nullable();

            // Step 2 — Home
            $table->string('home_type', 50)->nullable();
            $table->json('appliances')->nullable();          // array: ['ac','geyser',...]
            $table->json('peak_times')->nullable();          // array: ['evening','night',...]

            // Step 3 — Solar
            $table->boolean('has_solar')->nullable();
            $table->json('battery_types')->nullable();       // array: ['lifepo4',...]
            $table->decimal('solar_kw', 6, 1)->nullable();
            $table->decimal('loadshedding_hrs', 4, 1)->nullable();

            // Step 4 — Finances
            $table->decimal('monthly_income', 14, 2)->nullable();
            $table->decimal('monthly_fuel_exp', 14, 2)->nullable();
            $table->decimal('monthly_elec_bill', 14, 2)->nullable();

            // Step 5 — Goals
            $table->string('goal', 50)->nullable();
            $table->json('upgrades')->nullable();            // array: ['solar_add',...]
            $table->boolean('monitors_usage')->nullable();

            // Calculated results (server-side)
            $table->integer('score')->nullable();
            $table->decimal('estimated_elec_savings_percent', 5, 2)->nullable();
            $table->decimal('estimated_monthly_saving', 14, 2)->nullable();
            $table->decimal('estimated_annual_saving', 14, 2)->nullable();
            $table->decimal('estimated_fuel_saving', 14, 2)->nullable();
            $table->decimal('estimated_payback_years', 6, 2)->nullable();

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
        Schema::dropIfExists('roi_calculator_submissions');
    }
};

