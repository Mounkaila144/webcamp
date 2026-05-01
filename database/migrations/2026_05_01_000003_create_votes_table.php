<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->string('voter_ip', 45);
            $table->string('voter_fingerprint', 64)->nullable();
            $table->string('user_agent_hash', 64)->nullable();
            $table->enum('status', ['valid', 'duplicate', 'rejected', 'removed'])->default('valid');
            $table->string('removal_reason', 200)->nullable();
            $table->foreignId('removed_by_admin_id')->nullable()
                ->constrained('admin_users')->nullOnDelete();
            $table->timestamp('removed_at')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['candidate_id', 'voter_ip', 'created_at'], 'votes_anti_fraud_idx');
            $table->index(['status', 'created_at'], 'votes_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
