<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Regular users
        $user1 = User::create([
            'name'     => 'Alice Johnson',
            'email'    => 'alice@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $user2 = User::create([
            'name'     => 'Bob Smith',
            'email'    => 'bob@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // Seed sample projects
        $statuses = ['pending', 'approved', 'rejected'];
        $sampleProjects = [
            ['title' => 'E-Commerce Platform Redesign', 'status' => 'approved', 'user_id' => $user1->id],
            ['title' => 'Mobile App for Inventory', 'status' => 'pending',  'user_id' => $user1->id],
            ['title' => 'CRM System Integration',    'status' => 'rejected', 'user_id' => $user2->id],
            ['title' => 'AI Chatbot for Support',    'status' => 'pending',  'user_id' => $user2->id],
            ['title' => 'HR Portal Upgrade',         'status' => 'approved', 'user_id' => $user1->id],
            ['title' => 'Analytics Dashboard',       'status' => 'pending',  'user_id' => $user2->id],
        ];

        foreach ($sampleProjects as $data) {
            Project::create([
                'user_id'          => $data['user_id'],
                'title'            => $data['title'],
                'description'      => 'This is a sample project description for ' . $data['title'] . '.',
                'status'           => $data['status'],
                'rejection_reason' => $data['status'] === 'rejected' ? 'Project scope is not aligned with Q1 goals.' : null,
            ]);
        }
    }
}
