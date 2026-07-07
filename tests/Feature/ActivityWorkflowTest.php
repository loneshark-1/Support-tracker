<?php

use App\Models\ActivityDefinition;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->staff = User::factory()->create(['role' => 'staff']);
    ActivityDefinition::factory()->createMany([
        ['name' => 'Check server health', 'description' => 'Verify all services are running', 'category' => 'Monitoring', 'recurring' => 'daily', 'is_active' => true],
        ['name' => 'Review incoming requests', 'description' => 'Inspect new support tickets', 'category' => 'Support', 'recurring' => 'daily', 'is_active' => true],
    ]);
});

it('renders the dashboard for an authenticated user', function () {
    $response = $this->actingAs($this->staff)->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Dashboard');
    $response->assertSee('Active activities');
});

it('allows a user to update activity status via JSON request', function () {
    $activity = ActivityDefinition::first();

    $response = $this->actingAs($this->staff)
        ->postJson(route('activity.update'), [
            'activity_id' => $activity->id,
            'status' => 'done',
            'remark' => 'Completed during shift',
        ]);

    $response->assertStatus(200)
        ->assertJson(['message' => 'Activity updated successfully.', 'status' => 'done']);

    $this->assertDatabaseHas('activity_logs', [
        'activity_definition_id' => $activity->id,
        'user_id' => $this->staff->id,
        'status' => 'done',
        'remark' => 'Completed during shift',
    ]);
});

it('allows an admin to create a new activity definition', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('activity.store'), [
            'name' => 'Send daily summary',
            'description' => 'Email the support summary',
            'category' => 'Reporting',
            'recurring' => 'daily',
            'is_active' => '1',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('activity_definitions', [
        'name' => 'Send daily summary',
        'category' => 'Reporting',
        'recurring' => 'daily',
        'is_active' => true,
    ]);
});

it('prevents non-admin users from creating activity definitions', function () {
    $response = $this->actingAs($this->staff)
        ->post(route('activity.store'), [
            'name' => 'Unauthorized task',
            'recurring' => 'none',
        ]);

    $response->assertStatus(403);
});
