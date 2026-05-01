<?php

namespace Tests\Feature\Admin;

use App\Models\AdminUser;
use App\Models\Candidate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatesListTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_paginated(): void
    {
        $admin = AdminUser::factory()->create();
        Candidate::factory()->count(30)->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.candidates.index'))
            ->assertOk()
            ->assertSee('Candidat');
    }

    public function test_filter_by_status(): void
    {
        $admin = AdminUser::factory()->create();
        $pending  = Candidate::factory()->create(['first_name' => 'Pending', 'last_name' => 'User',  'status' => Candidate::STATUS_PENDING]);
        $validated = Candidate::factory()->validated()->create(['first_name' => 'Validated', 'last_name' => 'User']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.candidates.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Pending User')
            ->assertDontSee('Validated User');
    }

    public function test_search_by_email(): void
    {
        $admin = AdminUser::factory()->create();
        Candidate::factory()->create(['email' => 'unique-target@example.com', 'first_name' => 'Searched']);
        Candidate::factory()->create(['first_name' => 'Other']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.candidates.index', ['q' => 'unique-target']))
            ->assertOk()
            ->assertSee('Searched')
            ->assertDontSee('Other');
    }

    public function test_detail_shows_candidate(): void
    {
        $admin = AdminUser::factory()->create();
        $candidate = Candidate::factory()->create([
            'first_name' => 'Detail',
            'last_name'  => 'Person',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.candidates.show', $candidate))
            ->assertOk()
            ->assertSee('Detail Person')
            ->assertSee($candidate->email);
    }

    public function test_phone_masked_by_default_in_detail(): void
    {
        $admin = AdminUser::factory()->create();
        $candidate = Candidate::factory()->create(['phone' => '+22790123456']);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.candidates.show', $candidate));
        $response->assertOk();

        // In hidden span, full number is in HTML; masked variant is also there. Confirm the masked digits.
        $this->assertStringContainsString('+227 90 ** **', $response->getContent());
    }
}
