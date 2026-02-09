<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupporterType;
use App\Models\ContributionType;
use App\Models\PaymentMethod;
use App\Models\TaskCategory;
use App\Models\ResourceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@asociatie.ro',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Supporter Types
        $supporterTypes = [
            ['name' => 'Sponsor Principal', 'slug' => 'sponsor-principal', 'description' => 'Sponsor cu contribuție majoră', 'priority' => 1],
            ['name' => 'Sponsor Secundar', 'slug' => 'sponsor-secundar', 'description' => 'Sponsor cu contribuție medie', 'priority' => 2],
            ['name' => 'Partener', 'slug' => 'partener', 'description' => 'Partener strategic', 'priority' => 3],
            ['name' => 'Donator Individual', 'slug' => 'donator-individual', 'description' => 'Persoană fizică donatoare', 'priority' => 4],
        ];

        foreach ($supporterTypes as $type) {
            SupporterType::create($type);
        }

        // Contribution Types
        $contributionTypes = [
            ['name' => 'Donație', 'slug' => 'donatie', 'category' => 'financial', 'description' => 'Donație financiară'],
            ['name' => 'Sponsorizare', 'slug' => 'sponsorizare', 'category' => 'financial', 'description' => 'Contract de sponsorizare'],
            ['name' => 'Voluntariat', 'slug' => 'voluntariat', 'category' => 'non_financial', 'description' => 'Timp și muncă voluntară'],
        ];

        foreach ($contributionTypes as $type) {
            ContributionType::create($type);
        }

        // Payment Methods
        $paymentMethods = [
            ['name' => 'Transfer Bancar', 'slug' => 'transfer-bancar', 'description' => 'Transfer în cont bancar'],
            ['name' => 'Numerar', 'slug' => 'numerar', 'description' => 'Plată în numerar'],
            ['name' => 'Card', 'slug' => 'card', 'description' => 'Plată cu cardul'],
            ['name' => 'PayPal', 'slug' => 'paypal', 'description' => 'Plată prin PayPal'],
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::create($method);
        }

        // Task Categories
        $taskCategories = [
            ['name' => 'Administrativ', 'slug' => 'administrativ', 'color' => '#6B7280', 'description' => 'Sarcini administrative'],
            ['name' => 'Comunicare', 'slug' => 'comunicare', 'color' => '#3B82F6', 'description' => 'Sarcini de comunicare și PR'],
            ['name' => 'Financiar', 'slug' => 'financiar', 'color' => '#10B981', 'description' => 'Sarcini financiare și contabilitate'],
            ['name' => 'Evenimente', 'slug' => 'evenimente', 'color' => '#F59E0B', 'description' => 'Organizare evenimente'],
            ['name' => 'IT', 'slug' => 'it', 'color' => '#8B5CF6', 'description' => 'Sarcini tehnice și IT'],
            ['name' => 'Urgent', 'slug' => 'urgent', 'color' => '#EF4444', 'description' => 'Sarcini urgente'],
        ];

        foreach ($taskCategories as $category) {
            TaskCategory::create($category);
        }

        // Resource Categories
        $resourceCategories = [
            ['name' => 'Echipamente IT', 'slug' => 'echipamente-it', 'description' => 'Computere, laptopuri, periferice'],
            ['name' => 'Mobilier', 'slug' => 'mobilier', 'description' => 'Birouri, scaune, dulapuri'],
            ['name' => 'Materiale de Birou', 'slug' => 'materiale-birou', 'description' => 'Papetărie și consumabile'],
            ['name' => 'Echipamente Audio-Video', 'slug' => 'echipamente-av', 'description' => 'Camere, microfoane, proiectoare'],
            ['name' => 'Vehicule', 'slug' => 'vehicule', 'description' => 'Mașini și vehicule'],
        ];

        foreach ($resourceCategories as $category) {
            ResourceCategory::create($category);
        }
    }
}
