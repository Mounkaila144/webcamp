<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationsTest extends TestCase
{
    public function test_migrate_fresh_creates_all_business_tables(): void
    {
        Artisan::call('migrate:fresh');

        $expected = [
            'users',
            'sessions',
            'cache',
            'jobs',
            'failed_jobs',
            'candidates',
            'admin_users',
            'votes',
            'audit_logs',
            'blocked_ips',
            'settings',
            'admin_password_resets',
        ];

        foreach ($expected as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table [$table] is missing");
        }
    }

    public function test_candidates_table_columns_match_architecture(): void
    {
        Artisan::call('migrate:fresh');

        $cols = [
            'id', 'slug', 'first_name', 'last_name', 'email', 'phone',
            'university', 'study_level', 'photo_path', 'status',
            'rejected_reason', 'votes_count', 'consent_terms',
            'consent_image_rights', 'created_at', 'updated_at',
        ];

        foreach ($cols as $col) {
            $this->assertTrue(Schema::hasColumn('candidates', $col), "Missing column candidates.$col");
        }
    }

    public function test_votes_table_has_anti_fraud_index(): void
    {
        Artisan::call('migrate:fresh');

        $cols = [
            'id', 'candidate_id', 'voter_ip', 'voter_fingerprint',
            'user_agent_hash', 'status', 'removal_reason',
            'removed_by_admin_id', 'removed_at', 'created_at',
        ];

        foreach ($cols as $col) {
            $this->assertTrue(Schema::hasColumn('votes', $col), "Missing column votes.$col");
        }

        $indexes = collect(Schema::getIndexes('votes'))->pluck('name')->all();
        $this->assertContains('votes_anti_fraud_idx', $indexes, 'Anti-fraud composite index missing on votes');
    }

    public function test_migrate_rollback_then_migrate_succeeds(): void
    {
        Artisan::call('migrate:fresh');
        Artisan::call('migrate:rollback');
        $exit = Artisan::call('migrate');

        $this->assertSame(0, $exit, 'migrate after rollback should succeed');
        $this->assertTrue(Schema::hasTable('candidates'));
    }
}
