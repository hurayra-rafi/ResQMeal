<?php

namespace Tests\Feature;

use App\Models\Donor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DonorLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_donor_login_establishes_a_session_and_opens_the_dashboard(): void
    {
        $donor = Donor::create([
            'first_name' => 'Amina',
            'last_name' => 'Rahman',
            'email' => 'amina@example.com',
            'phone' => '0123456789',
            'city' => 'Dhaka',
            'donor_type' => 'individual',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/donor-login-check', [
            'email' => $donor->email,
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonMissingPath('donor.password');

        $this->assertSame($donor->id, session('donor.id'));
        $this->get('/donate')->assertOk();
    }

    public function test_failed_donor_login_does_not_establish_a_session(): void
    {
        $donor = Donor::create([
            'first_name' => 'Amina',
            'last_name' => 'Rahman',
            'email' => 'amina@example.com',
            'phone' => '0123456789',
            'city' => 'Dhaka',
            'donor_type' => 'individual',
            'password' => Hash::make('secret123'),
        ]);

        $this->postJson('/donor-login-check', [
            'email' => $donor->email,
            'password' => 'incorrect',
        ])->assertJsonPath('success', false);

        $this->assertFalse(session()->has('donor'));
        $this->get('/donate')->assertRedirect('/login');
    }
}
