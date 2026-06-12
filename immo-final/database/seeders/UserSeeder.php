<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $agency = Agency::create([
            'name' => 'Agence Immo Premium',
            'address' => 'Analakely, Antananarivo',
            'phone' => '+261 20 22 123 45',
            'email' => 'contact@immopremium.mg',
        ]);

        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@immo.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $agents = [
            ['name' => 'Jean-Pierre', 'email' => 'jeanpierre@immo.com', 'phone' => '+261 34 12 345 67'],
            ['name' => 'Marie-Claire', 'email' => 'marieclaire@immo.com', 'phone' => '+261 34 98 765 43'],
            ['name' => 'Antony', 'email' => 'antony@immo.com', 'phone' => '+261 33 11 223 34'],
        ];

        foreach ($agents as $agentData) {
            $user = User::create([
                'name' => $agentData['name'],
                'email' => $agentData['email'],
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => $agentData['phone'],
                'agency_id' => $agency->id,
            ]);

            Agent::create([
                'user_id' => $user->id,
                'agency_id' => $agency->id,
                'phone' => $agentData['phone'],
                'bio' => 'Agent immobilier basé à Antananarivo, spécialisé dans les transactions résidentielles et commerciales.',
            ]);
        }

        $clients = [
            ['name' => 'Lova', 'email' => 'lova@client.com'],
            ['name' => 'Sitraka', 'email' => 'sitraka@client.com'],
            ['name' => 'Fara', 'email' => 'fara@client.com'],
            ['name' => 'Hery', 'email' => 'hery@client.com'],
            ['name' => 'Miora', 'email' => 'miora@client.com'],
        ];

        foreach ($clients as $clientData) {
            User::create([
                'name' => $clientData['name'],
                'email' => $clientData['email'],
                'password' => Hash::make('password'),
                'role' => 'client',
            ]);
        }
    }
}
