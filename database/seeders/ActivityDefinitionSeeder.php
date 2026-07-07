<?php

namespace Database\Seeders;

use App\Models\ActivityDefinition;
use Illuminate\Database\Seeder;

class ActivityDefinitionSeeder extends Seeder
{
    public function run()
    {
        $activities = [
            [
                'name' => 'Daily SMS Count Check',
                'description' => 'Compare SMS count from logs vs billing system',
                'category' => 'SMS',
                'recurring' => 'daily'
            ],
            [
                'name' => 'System Health Check',
                'description' => 'Verify all servers are UP and APIs respond in <200ms',
                'category' => 'System',
                'recurring' => 'daily'
            ],
            [
                'name' => 'Pending Transaction Review',
                'description' => 'Check for stuck transactions in pending table',
                'category' => 'Finance',
                'recurring' => 'daily'
            ],
            [
                'name' => 'Database Backup Verification',
                'description' => 'Ensure nightly backup completed successfully',
                'category' => 'System',
                'recurring' => 'daily'
            ],
            [
                'name' => 'User Access Review',
                'description' => 'Review and audit user access permissions',
                'category' => 'Security',
                'recurring' => 'weekly'
            ]
        ];

        foreach ($activities as $activity) {
            ActivityDefinition::create($activity);
        }
    }
}