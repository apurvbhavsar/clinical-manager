<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedProducts();
        $this->seedAppointments();
    }

    /**
     * Create demo users with a 1:50 admin/clinician ratio.
     */
    protected function seedUsers(): void
    {
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $clinicianRole = Role::where('name', 'clinician')->firstOrFail();

        // Use existing admin if available; otherwise create one
        $admin = User::role('admin')->first();
        if (!$admin) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@clinic-demo.com'],
                [
                    'name' => 'Demo Admin',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $admin->syncRoles([$adminRole]);
        }

        // Ensure we end up with exactly 50 clinician users
        $currentClinicianCount = User::role('clinician')->count();
        $cliniciansToCreate = max(0, 50 - $currentClinicianCount);

        $clinicians = collect();
        if ($cliniciansToCreate > 0) {
            $clinicians = User::factory()
                ->count($cliniciansToCreate)
                ->create()
                ->each(function (User $user) use ($clinicianRole) {
                    $user->syncRoles([$clinicianRole]);
                });
        }

        // Get all clinician IDs (including existing ones) for data seeding
        $this->clinicianIds = User::role('clinician')->pluck('id')->all();

        // Store ids for later usage
        $this->adminId = $admin->id;
    }

    /**
     * Seed products for admin and clinicians.
     */
    protected function seedProducts(): void
    {
        $categories = [
            'Medical Equipment' => ['Diagnostic Tools', 'Surgical Instruments', 'Patient Monitoring'],
            'Pharmaceuticals' => ['Antibiotics', 'Pain Relief', 'Vitamins & Supplements'],
            'Medical Supplies' => ['Bandages & Dressings', 'Syringes & Needles', 'Personal Protective Equipment'],
            'Dental Products' => ['Dental Instruments', 'Dental Materials', 'Oral Care'],
            'Laboratory' => ['Lab Equipment', 'Test Kits', 'Lab Supplies'],
        ];

        // Helper to create a product
        $createProduct = function (int $userId) use ($categories) {
            $category = array_rand($categories);
            $subcategories = $categories[$category];
            $subcategory = $subcategories[array_rand($subcategories)];

            return Product::create([
                'user_id' => $userId,
                'category' => $category,
                'subcategory' => $subcategory,
                'name' => fake()->unique()->words(3, true),
                'price' => fake()->randomFloat(2, 10, 500),
                'quantity' => fake()->numberBetween(1, 200),
                'status' => fake()->randomElement(['active', 'inactive']),
            ]);
        };

        // Admin products (5 items)
        for ($i = 0; $i < 5; $i++) {
            $createProduct($this->adminId);
        }

        // Each clinician gets 2 products
        foreach ($this->clinicianIds as $clinicianId) {
            for ($i = 0; $i < 2; $i++) {
                $createProduct($clinicianId);
            }
        }
    }

    /**
     * Seed appointments for clinicians (and one for admin to demo visibility).
     */
    protected function seedAppointments(): void
    {
        $locations = [
            'Main Clinic - Downtown',
            'North Branch',
            'South Branch',
            'East Medical Center',
            'West Health Hub',
        ];

        $statuses = ['booked', 'completed', 'cancelled'];

        // Helper to generate appointment date based on status
        $appointmentDateForStatus = function (string $status): Carbon {
            return match ($status) {
                'completed' => Carbon::now()->subDays(fake()->numberBetween(1, 15))->setTime(rand(8, 17), [0, 15, 30, 45][array_rand([0, 1, 2, 3])]),
                'cancelled' => Carbon::now()->addDays(fake()->numberBetween(1, 7))->setTime(rand(8, 17), [0, 15, 30, 45][array_rand([0, 1, 2, 3])]),
                default => Carbon::now()->addDays(fake()->numberBetween(1, 30))->setTime(rand(8, 17), [0, 15, 30, 45][array_rand([0, 1, 2, 3])]),
            };
        };

        // Each clinician gets 2 appointments
        foreach ($this->clinicianIds as $clinicianId) {
            for ($i = 0; $i < 2; $i++) {
                $status = fake()->randomElement($statuses);
                Appointment::create([
                    'patient_name' => fake()->name(),
                    'clinic_location' => fake()->randomElement($locations),
                    'clinician_id' => $clinicianId,
                    'appointment_date' => $appointmentDateForStatus($status),
                    'status' => $status,
                ]);
            }
        }

        // Admin gets a few appointments for demo visibility (3 items)
        for ($i = 0; $i < 3; $i++) {
            $status = fake()->randomElement($statuses);
            Appointment::create([
                'patient_name' => fake()->name(),
                'clinic_location' => fake()->randomElement($locations),
                'clinician_id' => $this->adminId,
                'appointment_date' => $appointmentDateForStatus($status),
                'status' => $status,
            ]);
        }
    }

    /**
     * Store admin id and clinician ids for internal use.
     *
     * @var int
     */
    private int $adminId;

    /**
     * @var array<int>
     */
    private array $clinicianIds = [];
}

