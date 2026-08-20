<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\EmsCalculatorSubmission;
use App\Models\RoiCalculatorSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function ems_calculator_stores_submissions()
    {
        $payload = [
            'is_commercial' => false,
            'construction_type' => 'constructed',
            'city' => 'Lahore',
            'property_size' => '10-marla',
            'package' => null,
            'room_counts' => ['bedroom' => 2, 'bathroom' => 2],
            'geyser_count' => 1,
            'has_water_pump' => true,
            'has_installation' => true,
            'estimated_cost' => 45000.00,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789'
        ];

        $response = $this->postJson(route('ems.calculator.submit'), $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('ems_calculator_submissions', [
            'is_commercial' => false,
            'construction_type' => 'constructed',
            'city' => 'Lahore',
            'property_size' => '10-marla',
            'estimated_cost' => 45000.00,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789'
        ]);
    }

    /** @test */
    public function ems_calculator_requires_name_and_email()
    {
        $payload = [
            'is_commercial' => false,
            'estimated_cost' => 45000.00
        ];

        $response = $this->postJson(route('ems.calculator.submit'), $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email']);
    }

    /** @test */
    public function roi_calculator_requires_name_and_email()
    {
        $payload = [
            'monthly_elec_bill' => 25000,
        ];

        $response = $this->postJson(route('roi.calculator.submit'), $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email']);
    }

    /** @test */
    public function roi_calculator_stores_submissions_when_valid()
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'monthly_elec_bill' => 25000,
            'monthly_income' => 100000,
            'monthly_fuel_exp' => 15000,
            'daily_km' => 40,
            'loadshedding_hrs' => 2,
            'solar_kw' => 5,
            'score' => 75,
            'has_solar' => true,
            'monitors_usage' => true,
            'transport' => ['ev_car'],
            'fuel_types' => ['petrol'],
            'battery_types' => ['lifepo4']
        ];

        $response = $this->postJson(route('roi.calculator.submit'), $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('roi_calculator_submissions', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'monthly_elec_bill' => 25000
        ]);
    }

    /** @test */
    public function authenticated_admin_can_access_submissions()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.roi.submissions'));
        $response->assertStatus(200);

        $response2 = $this->actingAs($admin)->get(route('admin.ems.submissions'));
        $response2->assertStatus(200);
    }
}
