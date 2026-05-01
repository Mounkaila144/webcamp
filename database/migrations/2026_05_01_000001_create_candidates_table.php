<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('first_name', 60);
            $table->string('last_name', 60);
            $table->string('email', 120)->unique();
            $table->string('phone', 20)->unique();
            $table->string('university', 120)->index();
            $table->string('study_level', 40);
            $table->string('photo_path', 255);
            $table->enum('status', ['pending', 'validated', 'rejected'])->default('pending');
            $table->text('rejected_reason')->nullable();
            $table->unsignedInteger('votes_count')->default(0);
            $table->boolean('consent_terms');
            $table->boolean('consent_image_rights');
            $table->timestamps();

            $table->index('status');
            $table->index(['status', 'votes_count'], 'candidates_status_votes_idx');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
