<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'Mi Empresa',
            'cif' => 'J99570384',
            'slug' => 'mi-empresa',
            'email' => 'info@miempresa.com',
            'phone' => '+34600000000',
            'website' => 'https://miempresa.com',
            'logo_url' => 'https://placehold.co/200x200',
            'advance_booking_days' => 30,
            'cancellation_notice_hours' => 24,
            'rescheduling_notice_hours' => 24,
            'payment_type' => 'manual',
            'requires_confirmation' => false,
            'allow_recurring' => true,
            'is_active' => true,
        ]);
    }
}