<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = Doctor::pluck('id')->toArray();
        $services = Service::pluck('id')->toArray();

        if (empty($doctors) || empty($services)) {
            return;
        }

        $items = [
            [
                'patient_name' => 'عمر محمد',
                'patient_phone' => '0501234567',
                'doctor_id' => $doctors[0],
                'service_id' => $services[0],
                'appointment_date' => now()->addDays(3),
                'appointment_time' => '10:00:00',
                'status' => Appointment::STATUS_PENDING,
                'notes' => 'فحص دوري',
            ],
            [
                'patient_name' => 'فاطمة أحمد',
                'patient_phone' => '0559876543',
                'doctor_id' => $doctors[1] ?? $doctors[0],
                'service_id' => $services[1] ?? $services[0],
                'appointment_date' => now()->addDays(5),
                'appointment_time' => '14:30:00',
                'status' => Appointment::STATUS_CONFIRMED,
                'notes' => null,
            ],
        ];

        foreach ($items as $item) {
            Appointment::create($item);
        }
    }
}
