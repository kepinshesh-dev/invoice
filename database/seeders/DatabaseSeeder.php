<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('�� Starting database seeding...');
        
        // Seed clients first (required by invoices)
        $this->command->info('📋 Seeding clients...');
        $this->call(ClientSeeder::class);
        
        // Seed invoices (depends on clients)
        $this->command->info('📄 Seeding invoices...');
        $this->call(InvoiceSeeder::class);
        
        // Create default user for login
        $this->command->info('👤 Creating default user...');
        User::factory()->create([
            'name' => 'Kevin Admin',
            'email' => 'admin@kevininvoice.com',
            'password' => bcrypt('password'), // Default password: password
        ]);
        
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->info('🔑 Login credentials:');
        $this->command->info('   Email: admin@kevininvoice.com');
        $this->command->info('   Password: password');
    }
}
