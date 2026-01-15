<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create Super Admin
        $superAdminEmail = 'admin@admin.com';
        if (!\App\Models\CentralUser::where('email', $superAdminEmail)->exists()) {
            \App\Models\CentralUser::create([
                'name' => 'Super Admin',
                'email' => $superAdminEmail,
                'password' => bcrypt('password'), // In production, use non-obvious default
            ]);
            $this->command->info("Super Admin created: {$superAdminEmail} / password");
        }

        // 2. Create Default Tenant (Alpha Lab)
        $tenantId = 'alpha';
        if (!\App\Models\Tenant::find($tenantId)) {
            $tenant = \App\Models\Tenant::create(['id' => $tenantId]);
            $tenant->domains()->create(['domain' => 'alpha.localhost']); // Ensure hosts file maps this
            
            // Manual Job Dispatch to ensure DB exists
            // This is sometimes needed if Event listeners are not firing correctly in Seeder context
            \Illuminate\Support\Facades\Bus::dispatchSync(new \Stancl\Tenancy\Jobs\CreateDatabase($tenant));
            \Illuminate\Support\Facades\Bus::dispatchSync(new \Stancl\Tenancy\Jobs\MigrateDatabase($tenant));

            // Seed Tenant Data
            $tenant->run(function () {
                \App\Models\User::create([
                    'name' => 'Alpha Admin',
                    'email' => 'admin@alpha.com',
                    'password' => bcrypt('password'),
                    'role' => 'admin'
                ]);
                
                \App\Models\Test::create([
                    'name' => 'COVID-19 PCR',
                    'code' => 'PCR-001',
                    'base_price' => 150.00
                ]);
            });
            
            $this->command->info("Tenant 'alpha' created at http://alpha.localhost:5173");
            $this->command->info("Tenant Admin: admin@alpha.com / password");
        }
    }
}
