<?php

namespace Tests\Feature;

use App\Models\Prescription;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Role; // Add this import
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrescriptionAccessTest extends TestCase
{
    use RefreshDatabase;

    protected $doctor;
    protected $adminRole;
    protected $pharmacistRole;
    protected $customerRole;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles first
        $this->adminRole = Role::create(['name' => 'admin']);
        $this->pharmacistRole = Role::create(['name' => 'pharmacist']);
        $this->customerRole = Role::create(['name' => 'customer']);
        
        // Then create doctor
        $this->doctor = Doctor::factory()->create();

        $this->withoutMockingConsoleOutput();
    }

    public function test_admin_can_view_all_prescriptions()
    {
        $admin = User::factory()->create();
        $admin->roles()->attach($this->adminRole);
        
        Prescription::factory()->create(['doctor_id' => $this->doctor->id]);
        
        $response = $this->actingAs($admin)->get('/prescriptions');
        $response->assertStatus(200);
    }

    public function test_customer_can_only_view_their_prescriptions()
    {
        $customer = User::factory()->create();
        $customer->roles()->attach($this->customerRole);
        
        $prescription = Prescription::factory()->create([
            'user_id' => $customer->id,
            'doctor_id' => $this->doctor->id
        ]);
        
        $otherPrescription = Prescription::factory()->create(['doctor_id' => $this->doctor->id]);
        
        // Can view own
        $response = $this->actingAs($customer)
                         ->get('/prescriptions/'.$prescription->id);
        $response->assertStatus(200);
        
        // Cannot view others'
        $response = $this->actingAs($customer)
                         ->get('/prescriptions/'.$otherPrescription->id);
        $response->assertStatus(403);
    }

    public function test_pharmacist_can_view_but_not_delete()
    {
        $pharmacist = User::factory()->create();
        $pharmacist->roles()->attach($this->pharmacistRole);
        
        $prescription = Prescription::factory()->create(['doctor_id' => $this->doctor->id]);
        
        // Can view
        $response = $this->actingAs($pharmacist)
                         ->get('/prescriptions/'.$prescription->id);
        $response->assertStatus(200);
        
        // Cannot delete
        $response = $this->actingAs($pharmacist)
                         ->delete('/prescriptions/'.$prescription->id);
        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_prescriptions()
    {
        $prescription = Prescription::factory()->create(['doctor_id' => $this->doctor->id]);
        
        $response = $this->get('/prescriptions');
        $response->assertRedirect('/login');
        
        $response = $this->get('/prescriptions/'.$prescription->id);
        $response->assertRedirect('/login');
    }
}