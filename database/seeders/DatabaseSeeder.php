<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Complaint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin BESTAMA',
            'email'    => 'admin@bestama.ma',
            'password' => Hash::make('password'),
        ]);

        // Vehicles
        $vehicles = [
            ['code' => 'BUS-001', 'name' => 'Mercedes Citaro 001', 'driver_name' => 'Ahmed Benjelloun'],
            ['code' => 'BUS-002', 'name' => 'Volvo B8R 002',       'driver_name' => 'Youssef Alami'],
            ['code' => 'BUS-003', 'name' => 'MAN Lion City 003',   'driver_name' => 'Khalid Tazi'],
            ['code' => 'BUS-004', 'name' => 'Iveco Crossway 004',  'driver_name' => 'Hassan Berrada'],
            ['code' => 'BUS-005', 'name' => 'Setra S 415 005',     'driver_name' => 'Omar Fassi'],
        ];

        foreach ($vehicles as $v) {
            Vehicle::create($v);
        }

        // Sample complaints
        $types = [
            'Comportement de conducteur',
            'Retard',
            'État de la voiture',
            'Point de ramassage',
            'GPS / Géolocalisation',
        ];
        $statuses = ['En attente', 'En cours', 'Résolu'];

        for ($i = 0; $i < 40; $i++) {
            $date = now()->subDays(rand(0, 90));
            Complaint::create([
                'reference_number' => 'REC-' . $date->format('Ymd') . '-' . strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6)),
                'vehicle_id'       => rand(1, 5),
                'full_name'        => fake()->name(),
                'passenger_code'   => 'PASS-' . rand(1000, 9999),
                'complaint_type'   => $types[array_rand($types)],
                'incident_date'    => $date->toDateString(),
                'incident_time'    => sprintf('%02d:%02d', rand(6, 22), rand(0, 59)),
                'description'      => fake()->paragraph(),
                'status'           => $statuses[array_rand($statuses)],
                'created_at'       => $date,
                'updated_at'       => $date,
            ]);
        }
    }
}
