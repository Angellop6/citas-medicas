<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        Appointment::create([
            'patient_name' => 'Paola Gómez',
            'date' => Carbon::today()->toDateString(),
            'time' => '17:00:00',
            'status' => 'pending'
        ]);

        Appointment::create([
            'patient_name' => 'Carlos Ruiz',
            'date' => Carbon::today()->toDateString(),
            'time' => '18:30:00',
            'status' => 'pending'
        ]);

        Appointment::create([
            'patient_name' => 'Ana Martínez',
            'date' => Carbon::yesterday()->toDateString(),
            'time' => '10:00:00',
            'status' => 'attended'
        ]);
    }
}
