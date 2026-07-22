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
        // 1. Create Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@construction.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password')]
        );
        
        $engineer = User::firstOrCreate(
            ['email' => 'engineer@construction.com'],
            ['name' => 'Jane Engineer', 'password' => bcrypt('password')]
        );
        
        $client = User::firstOrCreate(
            ['email' => 'client@construction.com'],
            ['name' => 'Bob Client', 'password' => bcrypt('password')]
        );

        // 2. Create Workspace for Admin
        $workspace = \App\Models\Workspace::create([
            'user_id' => $admin->id,
            'name' => 'Demo Engineering Office',
            'type' => 'Municipal Engineering Office',
            'location' => 'Demo City'
        ]);

        $workspace->teamMembers()->create(['user_id' => $engineer->id, 'role' => 'Admin', 'status' => 'accepted']);
        $workspace->teamMembers()->create(['user_id' => $client->id, 'role' => 'Admin', 'status' => 'accepted']);

        // 3. Create Projects for Admin
        $projects = \App\Models\Project::factory(3)->create(['user_id' => $admin->id, 'workspace_id' => $workspace->id]);

        foreach ($projects as $project) {

            // 4. Create Tasks
            \App\Models\Task::factory(10)->create([
                'project_id' => $project->id,
                'assigned_to' => fake()->randomElement([$admin->id, $engineer->id, $client->id, null]),
            ]);

            // 5. Create Budget Transactions
            for ($i = 0; $i < 5; $i++) {
                $project->budgetTransactions()->create([
                    'date' => fake()->date(),
                    'description' => fake()->sentence(3),
                    'category' => fake()->randomElement(['Labor', 'Materials', 'Permits', 'Equipment']),
                    'budgeted_amount' => fake()->randomFloat(2, 1000, 50000),
                    'actual_amount' => fake()->randomFloat(2, 800, 55000),
                    'type' => 'expense',
                ]);
            }

            // 6. Create Documents (Metadata only)
            for ($i = 0; $i < 5; $i++) {
                $project->documents()->create([
                    'uploaded_by' => $admin->id,
                    'name' => fake()->word() . '.pdf',
                    'file_path' => 'documents/demo/' . fake()->uuid() . '.pdf', 
                    'file_size' => fake()->numberBetween(1000, 1000000),
                    'file_type' => 'application/pdf',
                    'folder' => fake()->randomElement(['Blueprints', 'Contracts', 'Invoices', null]),
                ]);
            }
        }
    }
}
